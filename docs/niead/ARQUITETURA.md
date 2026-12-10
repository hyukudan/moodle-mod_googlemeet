# Arquitetura da camada NIEAD

## 1. Cenário

- **Conta central**: conta Google de um domínio Workspace **independente da UFAC**, licenciada
  para gravar. Organiza todas as salas; as gravações ficam no Drive dela.
- **Alunos, professores e tutores**: qualquer conta Google (Gmail, @ufac.br, outros domínios) ou
  até sem conta Google. O e-mail usado no Moodle pode não ser o da conta Google da pessoa.
- **Moodle**: 5.2 em produção; plugin suporta 5.0 a 5.3.

## 2. Fluxo

```
Professor cria a atividade (modo conta central)
  └─ client::create_meeting_event() → meeting_service::create_for_instance()
       1. Meet API  spaces.create
            accessType (config), moderation ON, autoRecordingGeneration ON/OFF
       2. participants::get_desired(curso)
            alunos → convidados | professores/tutores → COHOST
            e-mail = campo de perfil "googleemailfield" ou e-mail do Moodle
       3. Calendar events.insert na agenda da conta central
            Plano A: conferenceData apontando para a sala do passo 1
            Plano B (se o Agenda recusar ou trocar a sala): createRequest
                     → spaces.get(meetingCode) → spaces.patch (config)
            attendees = todos; convidados não veem a lista
       4. Meet API spaces.members.create (COHOST) para cada professor/tutor
       5. googlemeet_add_instance grava spacename, meetingcode, autorecord,
          syncparticipants e a tabela googlemeet_members

Inscrição/papel muda → observer → tarefa ad hoc do curso (5 min) → meeting_service::sync_participants()
Tarefa sync_participants (de hora em hora) → rede de segurança para salas com aulas futuras

Aula → gravação automática → Drive da conta central
  └─ sincronização do fork (process_autosync / manual), agora como conta central
       → gravações, notas, transcrição, página por gravação etc.
```

O fork procura os usuários do Moodle pelo `creatoremail` para "se passar" pelo organizador nas
tarefas. A conta central normalmente não é usuário do Moodle, então `local\organiser` devolve o
admin principal e o `client` usa o token da conta do sistema.

## 3. Escopos da conta do sistema

`client::get_scopes()` (Drive, Calendar e, se a presença estiver ligada, `meetings.space.readonly`)
mais `meetings.space.created` e `meetings.space.settings`. O callback
`mod_googlemeet_oauth2_system_scopes()` só pede esses escopos para o issuer escolhido e no modo
conta central. Ao mudar escopos, **reconectar a conta do sistema**.

## 4. Configuração do Workspace da conta central (domínio independente)

No Admin Console desse domínio, para a unidade organizacional da conta central:

| Onde | O que |
|---|---|
| Google Meet › Vídeo | Gravação **ativada** |
| Google Meet › Segurança | Permitir participantes **externos** ao domínio |
| Google Meet › Coorganizadores | Gerenciamento por organizador ativado |
| Google Drive › Compartilhamento | Permitir compartilhar **fora do domínio** (senão as gravações não abrem para os alunos) |
| Google Agenda › Compartilhamento | Permitir convites para fora do domínio |
| Segurança › Controles de API | Liberar o app OAuth (projeto Google Cloud) |

Projeto Google Cloud **no mesmo domínio** da conta central, com tela de consentimento **Interna**
(evita verificação do Google para o escopo restrito `drive`) e as APIs Calendar, Drive e Meet REST.

## 5. Acesso à sala (`accesstype`)

| Valor | Quem entra direto | Bom para |
|---|---|---|
| TRUSTED (padrão) | contas do domínio central e convidados do evento **logados com a conta convidada** | segurança; quem usa outra conta pede para entrar |
| OPEN | qualquer pessoa com o link (o link só aparece no curso) | turmas com muitos alunos sem conta Google ou com contas diferentes |
| RESTRICTED | só convidados | aulas fechadas |

Com contas externas, o mais comum é o aluno estar logado no navegador com outra conta Google: em
TRUSTED ele cai na "sala de espera". O campo de perfil `googleemailfield` reduz isso.

## 6. Gravações e compartilhamento

O fork compartilha cada gravação como **"qualquer pessoa com o link"** quando
`makerecordingspublic` está ligado (padrão). Como os alunos não são do domínio da conta central,
é a única opção que funciona para todos no player embutido. A alternativa (compartilhar com o
e-mail de cada participante) só funciona para quem estiver logado com aquela conta Google: está no
roadmap como opção.

## 7. Pontos a validar no spike (`cli/spike.php`)

1. Plano A: o Agenda aceita `conferenceData` apontando para sala criada pela Meet API?
2. Plano B: `spaces.members.create` funciona em sala criada pelo Agenda?
3. **COHOST com conta de fora do domínio** (Gmail, @ufac.br) é aceito? Se não, restringir com
   `cohostdomains` ou criar contas dos tutores no domínio central.
4. Moderação precisa estar ON para COHOST?
5. Limite de convidados por evento e cota da Calendar API com turmas grandes.
6. Tempo até a gravação aparecer no Drive.
7. Comportamento de TRUSTED com aluno logado em outra conta.

Registre as respostas em `docs/niead/SPIKE.md` (sem e-mails reais).
