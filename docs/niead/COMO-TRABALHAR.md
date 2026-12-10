# Como trabalhar neste projeto com o Claude

## 1. Repositório no GitHub (uma vez)

1. Faça **Fork** de https://github.com/hyukudan/moodle-mod_googlemeet (na sua conta ou numa
   organização do NIEAD). Isso mantém o histórico e os créditos.
2. Envie a branch `niead/main` deste pacote para o fork:

   ```bash
   unzip moodle-mod_googlemeet-niead-projeto.zip && cd moodle-mod_googlemeet
   git remote set-url origin https://github.com/SEU_USUARIO/moodle-mod_googlemeet.git
   git remote add upstream https://github.com/hyukudan/moodle-mod_googlemeet.git
   git push -u origin niead/main
   ```

3. No GitHub, defina `niead/main` como branch padrão do fork.
4. Para trazer novidades do hyukudan depois: `git fetch upstream && git merge upstream/master`
   (as mudanças NIEAD no código dele estão marcadas com `// NIEAD:`).

## 2. Claude Code na nuvem

1. Em claude.ai, conecte o GitHub e autorize o fork.
2. Abra **claude.ai/code**, escolha o repositório e a branch `niead/main`.
3. O Claude lê o `CLAUDE.md` sozinho. Peça um item do `docs/niead/ROADMAP.md` por vez.
4. Ele abre um pull request; o GitHub Actions testa em Moodle 5.0, 5.1, 5.2 e 5.3.

## 3. Homologação

O Claude na nuvem não acessa o Google nem o Moodle do NIEAD. Fluxo:

1. Instale o zip instalável num Moodle 5.2 de homologação.
2. Configure o Google Cloud e o Workspace da conta central (ARQUITETURA §4).
3. Moodle: Serviços OAuth 2 › Google (client id/secret do projeto) → plugin: escolher o serviço,
   modo **Conta central**, salvar → voltar em Serviços OAuth 2 e **Conectar conta do sistema**
   com a conta que grava.
4. Rode o spike a partir da raiz do Moodle:

   ```bash
   sudo -u www-data php public/mod/googlemeet/cli/spike.php --check     # Moodle 5.1+
   sudo -u www-data php public/mod/googlemeet/cli/spike.php --create-space
   ```

5. Cole as saídas (sem e-mails reais) em `docs/niead/SPIKE.md` e peça ao Claude para ajustar.
