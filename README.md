🎓 CSM SmartSchool
Plataforma Web Integrada de Gestão Escolar
Autor: Bobontcha Luis Gomes
Instituição académica: Instituto Politécnico de Tomar, Portugal
Curso: Mestrado em Engenharia Informática
Ano: 2026
Instituição beneficiária: Complexe Scolaire Multinational (CSM), Bissau, Guiné-Bissau

Tecnologias: Laravel 12 | PHP 8.2 | MySQL | Bootstrap 5 | JavaScript | HTML5 | CSS3

📖 1. Apresentação do Projeto
O CSM SmartSchool é uma plataforma web de gestão escolar desenvolvida para apoiar a transformação digital do Complexe Scolaire Multinational (CSM), uma instituição de ensino localizada em Bissau, Guiné-Bissau.

O projeto surgiu da necessidade de modernizar os processos académicos, administrativos e de comunicação da instituição, tradicionalmente realizados através de documentos físicos, folhas de cálculo e procedimentos manuais.

Estas práticas dificultavam a centralização da informação, aumentavam o risco de erros administrativos e tornavam mais demoradas atividades como matrículas, registo de assiduidade, lançamento de avaliações e elaboração de relatórios.

Para responder a estes desafios, foi desenvolvida uma solução informática integrada que permite gerir os principais processos escolares num único ambiente digital, acessível através de navegadores web.

A plataforma procura melhorar a organização institucional, simplificar as tarefas administrativas, facilitar o acompanhamento académico dos alunos e reforçar a comunicação entre os diferentes membros da comunidade educativa.

🎯 2. Objetivos
Objetivo geral
Desenvolver uma plataforma web integrada para informatizar, centralizar e otimizar os processos académicos, administrativos e comunicacionais do Complexe Scolaire Multinational.

Objetivos específicos
Digitalizar os processos de matrícula e inscrição escolar.
Centralizar a gestão de alunos, professores, turmas e disciplinas.
Automatizar o registo e acompanhamento da assiduidade.
Facilitar o lançamento, cálculo e consulta de avaliações.
Disponibilizar boletins escolares e relatórios académicos.
Melhorar a comunicação entre a escola e a comunidade educativa.
Organizar horários, eventos e atividades institucionais.
Implementar mecanismos de autenticação e controlo de permissões.
Disponibilizar uma interface responsiva e multilingue.
⚙️ 3. Principais Funcionalidades
O CSM SmartSchool está organizado em módulos interligados que permitem executar diferentes atividades escolares.

👥 Gestão de Utilizadores
Permite criar, consultar, atualizar e gerir contas de utilizadores, atribuindo funções e permissões de acordo com as responsabilidades de cada perfil.

🎓 Gestão de Alunos e Matrículas
Disponibiliza funcionalidades para:

Registo e atualização dos dados dos alunos.
Associação de encarregados de educação.
Inscrição dos alunos em turmas e anos letivos.
Consulta do histórico académico.
Pesquisa de alunos e emissão de comprovativos.
📚 Gestão Académica
Permite administrar anos letivos, níveis de ensino, turmas, disciplinas e atribuições de professores.

A associação entre professores, disciplinas e turmas assegura que cada docente tenha acesso às atividades académicas sob a sua responsabilidade.

📝 Gestão de Avaliações
Os professores autorizados podem registar e atualizar classificações.

O sistema disponibiliza funcionalidades de cálculo de médias, consulta de resultados e geração de boletins escolares.

Os alunos e encarregados de educação podem consultar as informações académicas a que estão autorizados a aceder.

📅 Gestão da Assiduidade
Permite registar presenças, faltas, atrasos e justificações, mantendo um histórico organizado da frequência escolar.

Os registos podem ser consultados por aluno, turma, disciplina e período letivo.

💬 Comunicação Institucional
A plataforma integra:

Mensagens internas entre utilizadores.
Espaços de comunicação entre professores.
Comunicação entre pais e encarregados de educação.
Comunicação interna da direção.
Publicação de anúncios institucionais.
Espaços colaborativos para partilha de informações e conteúdos.
🗓️ Gestão de Eventos e Horários
Permite organizar eventos académicos, definir datas, salas e horários, consultar calendários institucionais e exportar horários em formato PDF.

📊 Relatórios e Estatísticas
O sistema disponibiliza relatórios académicos e de assiduidade, incluindo:

Médias por turma e disciplina.
Identificação de alunos com melhor desempenho.
Identificação de alunos em risco académico.
Estatísticas de presenças e faltas.
Comparação da assiduidade entre turmas.
Exportação de relatórios em PDF.
Estas funcionalidades apoiam a monitorização das atividades escolares e a tomada de decisões administrativas e pedagógicas.

🔐 4. Segurança e Perfis de Acesso
O CSM SmartSchool implementa mecanismos de autenticação e controlo de acesso baseados nas funções dos utilizadores.

A plataforma contempla nove perfis principais:

Administrador: gestão geral do sistema.
Direção: acompanhamento e gestão institucional.
Secretário de Direção: comunicação institucional e organização de eventos.
Secretário Administrativo: gestão de alunos e inscrições.
Secretário Financeiro: acesso às funcionalidades administrativas autorizadas.
Secretário Pedagógico: acompanhamento das atividades académicas.
Professor: gestão de avaliações e assiduidade.
Encarregado de Educação: acompanhamento académico dos educandos.
Aluno: consulta das próprias informações escolares.
A segurança é reforçada através de middleware, validação de formulários, proteção CSRF, gestão de sessões e armazenamento de palavras-passe através de hashes.

💻 5. Tecnologias Utilizadas
O projeto foi desenvolvido com as seguintes tecnologias:

Tecnologia	Utilização
Laravel 12	Framework principal
PHP 8.2	Lógica de negócio
MySQL	Base de dados relacional
Blade	Construção das interfaces
HTML5 e CSS3	Estrutura e apresentação
Bootstrap 5	Interfaces responsivas
JavaScript e AJAX	Interatividade
Eloquent ORM	Gestão dos dados
XAMPP	Ambiente local
Composer	Gestão de dependências
Git e GitHub	Controlo de versões
A aplicação segue o padrão arquitetural Model-View-Controller (MVC), que permite separar a apresentação, as regras de negócio e o acesso aos dados.

Esta organização facilita a manutenção, a evolução e a integração de novas funcionalidades.

🌍 6. Acessibilidade e Internacionalização
O CSM SmartSchool foi concebido para funcionar através de navegadores web, permitindo a utilização em computadores, tablets e smartphones.

A plataforma disponibiliza suporte para três idiomas:

🇫🇷 Francês
🇵🇹 Português
🇬🇧 Inglês
A internacionalização procura facilitar a utilização do sistema por diferentes membros da comunidade escolar.

🧪 7. Testes e Validação
Durante o desenvolvimento foram realizados testes funcionais para verificar o comportamento dos principais módulos.

Os testes abrangeram autenticação, gestão de utilizadores, matrículas, avaliações, assiduidade, comunicação, eventos, horários e controlo de permissões.

Os resultados documentados demonstraram que as funcionalidades avaliadas responderam adequadamente aos cenários definidos.

A avaliação foi realizada num ambiente local controlado, com dados de demonstração, não constituindo ainda uma validação em produção com um elevado número de utilizadores simultâneos.

🚀 8. Resultados e Contributos
O desenvolvimento do CSM SmartSchool demonstrou a viabilidade de uma solução integrada para apoiar a modernização da gestão escolar.

Entre os principais contributos destacam-se:

Centralização da informação académica e administrativa.
Redução da dependência de documentos físicos.
Automatização de procedimentos escolares.
Maior facilidade de consulta e atualização dos dados.
Melhoria dos mecanismos de comunicação institucional.
Disponibilização de indicadores para acompanhamento académico.
Reforço do controlo de acesso à informação.
O projeto constitui uma aplicação prática de conhecimentos de Engenharia Informática na resolução de necessidades reais de uma instituição de ensino.

🔮 9. Perspetivas Futuras
Embora os principais objetivos tenham sido alcançados, estão previstas possibilidades de evolução, nomeadamente:

Desenvolvimento de aplicações móveis para Android e iOS.
Integração de notificações em tempo real.
Envio automático de notificações por email e SMS.
Expansão das funcionalidades de gestão financeira.
Integração com plataformas de ensino à distância.
Desenvolvimento de dashboards analíticos avançados.
Aplicação de inteligência artificial para apoio à tomada de decisão.
Estas melhorias poderão ampliar as capacidades da plataforma e reforçar o seu contributo para a transformação digital da instituição.

👨‍💻 10. Autor e Contexto Académico
Bobontcha Luis Gomes

Projeto desenvolvido no âmbito do Mestrado em Engenharia Informática, na Escola Superior de Tecnologia de Tomar, do Instituto Politécnico de Tomar, Portugal.

Orientação académica:

Professora Ana Lopes
Professor Renato Eduardo Silva Panda
Ano: 2026
