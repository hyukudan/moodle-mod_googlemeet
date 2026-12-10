# CLAUDE.md — mod_googlemeet (edição NIEAD/UFAC)

Instruções para o Claude Code neste repositório. Leia antes de qualquer alteração.

## O que é

Fork do `mod_googlemeet` mantido pelo NIEAD/UFAC, sobre o fork de **hyukudan** (2.30.1, GPL v3),
que por sua vez vem do plugin original de **Rone Santos**. O componente continua `mod_googlemeet`
(instalações antigas atualizam no lugar). Créditos dos autores anteriores ficam nos cabeçalhos.

O fork base já traz: agenda e recorrência, lembretes, sincronização de gravações pelo Drive,
página por gravação, progresso de visualização, conclusão, presença via Meet API e IA (Gemini).

A camada NIEAD acrescenta o **modo conta central**:

- Uma conta Google de um **domínio Workspace próprio** (não é o domínio da UFAC) organiza todas as
  salas e grava. Ela é conectada como *conta do sistema* do serviço OAuth 2 do Moodle.
- Sala criada pela Meet API com **gravação automática** e moderação.
- **Alunos convidados** no evento do Google Agenda; **professores e tutores coorganizadores**.
- Participantes acompanham inscrições (observer + tarefas).
- Alunos e tutores usam **qualquer conta Google** (Gmail, UFAC, outros). O e-mail Google pode vir
  de um campo de perfil personalizado (`googleemailfield`).

Detalhes: `docs/niead/ARQUITETURA.md`. Ordem de trabalho: `docs/niead/ROADMAP.md`.

## Compatibilidade

- **Moodle 5.0 a 5.3** (`requires = 2025041400`, `supported = [500, 503]`). Produção do NIEAD: 5.2.
- PHP 8.2+ (Moodle 5.3 exige 8.3+). Pode usar sintaxe moderna (readonly, enums, `match`, `fn`).
- Bootstrap 5 (`data-bs-*`). Moodle 5.1+ usa `public/`: para arquivos do plugin use `__DIR__` ou
  `$CFG->dirroot . '/mod/googlemeet'` (o core resolve), nunca caminhos montados à mão para `public/`.
- Ao sair o Moodle 6.0, revisar `supported` e a matriz do CI.

## Onde fica cada coisa (camada NIEAD)

| Arquivo | Papel |
|---|---|
| `classes/local/google/system_client.php` | modo, issuer, cliente OAuth da conta do sistema, escopos |
| `classes/local/google/api.php` | REST de Calendar v3, Meet v2 e Drive v3 (sem lógica de Moodle) |
| `classes/local/meeting_service.php` | cria sala + evento (plano A/B), COHOSTs, sincroniza participantes |
| `classes/local/participants.php` | papéis do curso → convidados/COHOST, e-mail Google alternativo |
| `classes/local/organiser.php` | resolve o "usuário organizador" (conta central → admin) |
| `classes/observer.php`, `db/events.php` | inscrição/papel mudou → tarefa ad hoc do curso |
| `classes/task/sync_participants.php`, `sync_course_participants.php` | sincronização |
| `cli/spike.php` | testa cada chamada da API com a conta real |

Pontos de integração no código do fork (todos marcados com `NIEAD`):
`client::get_user_oauth_client()`, `client::create_meeting_event()`, `client::logout()`,
`client::print_user_info()`, `calendar_sync::find_creator()`, `process_autosync`,
`process_recording_enrichment`, `fetch_attendance`, `googlemeet_add_instance()`,
`googlemeet_delete_instance()`, `mod_form`, `settings.php`, privacy provider.

## Regras

- **Mexa o mínimo no código do fork** e marque cada mudança com um comentário `// NIEAD:`.
  Isso facilita trazer atualizações do hyukudan (`git remote add upstream ...`).
- Código novo NIEAD vai em `classes/local/google/` ou `classes/local/` e em testes `tests/niead_*_test.php`.
- Testes no estilo do fork: `namespace mod_googlemeet;`, `final class ..._test`,
  atributo `#[CoversClass(...)]`.
- Comentários e chaves de string em inglês; textos em `lang/en` **e** `lang/pt_br`, em ordem alfabética.
  (`lang/es` cai para o inglês; não precisa traduzir.)
- Toda mudança de banco: `db/install.xml` + `db/upgrade.php` + `version.php` + privacy provider.
- Chamadas ao Google da camada NIEAD só via `local\google\api`. Erros do Google não podem quebrar a
  página do aluno: registre (`debugging`/`mtrace`) e deixe a tarefa tentar de novo.
- Nunca commitar credenciais, tokens, client secret ou e-mails reais (nem em testes ou docs).
- A IA (Gemini) fica **desligada** no NIEAD até decisão institucional (LGPD). Não ative por padrão.

## Verificação

Sem Moodle: `find . -name '*.php' -not -path './vendor/*' -print0 | xargs -0 -n1 php -l`

Com Moodle (o CI faz isso em 5.0, 5.1, 5.2 e 5.3):

```bash
moodle-plugin-ci phplint && moodle-plugin-ci phpcs --max-warnings 0 && moodle-plugin-ci validate \
  && moodle-plugin-ci savepoints && moodle-plugin-ci mustache && moodle-plugin-ci phpunit
```

Antes de concluir: lint limpo, strings em `en` e `pt_br`, schema coerente, item marcado em
`docs/niead/ROADMAP.md`.
