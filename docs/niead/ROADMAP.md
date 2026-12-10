# Roadmap NIEAD

Cada item cabe numa sessão do Claude Code. Marque `[x]` ao concluir.

## Fase 0 — Base (feito nesta versão)

- [x] Base trocada para o fork do hyukudan 2.30.1; branch `niead/main`
- [x] `version.php` 3.0.0-dev, Moodle 5.0 a 5.3; CI 5.0/5.1/5.2/5.3
- [x] Modo conta central: `system_client`, escopos via callback, `client` usando a conta do sistema
- [x] Criação da sala pela Meet API (plano A/B), gravação automática, `accesstype`
- [x] Convidados e COHOSTs (`participants`, `meeting_service`), e-mail Google por campo de perfil
- [x] Observer de inscrição, tarefas `sync_participants` e `sync_course_participants`
- [x] Organizador sem usuário Moodle (`local\organiser`) nas tarefas do fork
- [x] Schema (`spacename`, `meetingcode`, `autorecord`, `syncparticipants`, `googlemeet_members`)
- [x] Configurações, strings en/pt_br, privacy provider, testes PHPUnit, `cli/spike.php`

## Fase 1 — Validação com a conta real

- [ ] Instalar em homologação (Moodle 5.2), conectar a conta do sistema
- [ ] Rodar o spike e registrar em `docs/niead/SPIKE.md`
- [ ] Ajustar plano A/B e regra de COHOST externo conforme o spike
- [ ] Rodar PHPUnit/Behat do fork no CI e corrigir o que a camada NIEAD quebrar

## Fase 2 — Formulário e edição

- [ ] Editar `autorecord`/`syncparticipants` em atividades existentes (patch da sala + sync)
- [ ] Esconder o campo de URL manual no modo conta central
- [ ] Modo de grupo: convidar só os membros do grupo da atividade
- [ ] Aviso no formulário quando o curso tem alunos sem e-mail Google válido

## Fase 3 — Gravações

- [ ] Localizar gravações também pela Meet API (`conferenceRecords` → `driveDestination`) para
      não depender do nome do arquivo
- [ ] Opção de compartilhamento "só participantes" (permissão Drive por e-mail)
- [ ] Transcrição automática (`transcriptionConfig`) como opção

## Fase 4 — Operação

- [ ] Página de status do admin: conta central, escopos concedidos, última sync de participantes
- [ ] Backup/restore dos campos novos
- [ ] Completar tradução `pt_br` do fork (hoje ~285 de ~850 strings)
- [ ] Documentação para professores (pt-BR)
- [ ] Release 3.0.0
