/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.20-11.8.9-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: idsacz
-- ------------------------------------------------------
-- Server version	11.8.9-MariaDB-0+deb13u1 from Debian

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `news`
--

DROP TABLE IF EXISTS `news`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `news` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `shortcut` varchar(10) NOT NULL,
  `message_title_CZ` varchar(512) NOT NULL,
  `message_short_CZ` text NOT NULL,
  `message_long_CZ` text NOT NULL,
  `message_title_EN` varchar(512) NOT NULL,
  `message_short_EN` text NOT NULL,
  `message_long_EN` text NOT NULL,
  `date` date NOT NULL,
  `html_link_CZ` varchar(1024) DEFAULT NULL,
  `html_link_EN` varchar(1024) DEFAULT NULL,
  `image_path` varchar(500) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `shortcut` (`shortcut`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_czech_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `news`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `news` WRITE;
/*!40000 ALTER TABLE `news` DISABLE KEYS */;
INSERT INTO `news` VALUES
(1,'SILVERLAKE','Nový majitel ARISu mění produktovou strategii','Poté, co byla v květnu 2023 skupina Software AG převzata americkým investičním fondem Silver Lake, zahájila nový rok řadou dalších strategických změn.','Poté, co byla v květnu 2023 skupina Software AG převzata americkým investičním fondem Silver Lake, zahájila nový rok řadou dalších strategických změn. Oznámila, že ARIS a několik dalších produktů budou na trhu nyní vystupovat jako samostatné společnosti, vedené jejich stávajícími manažerskými týmy.\r\nVývoj a podporu pro ARIS nyní zajišťuje společnost SAG Aris GmbH.\r\nTakže zatímco vlastníci se mění, řada klíčových lidí stojících za produktem zůstává stejná. Nic nového v dlouhé historii ARISu.','New ARIS owner changes product strategy','The Software AG group, after it had been acquired by an US private equity group Silver Lake in May 2023, started the new year with a slew of strategic changes, announcing the relaunch of ARIS products and few other ones as standalone businesses.','The Software AG group, after it had been acquired by an US private equity group Silver Lake in May 2023, started the new year with a slew of strategic changes, announcing the relaunch of ARIS products and few other ones as standalone businesses. Each led by their own management teams.\r\nARIS development and support is now provided by SAG Aris GmbH.\r\nSo, while the owners are changing, many of the key people behind the product remain. Nothing new in a long ARIS history.','2025-01-09','','',''),
(2,'EXPO2025','EXPO 2025','V rámci účasti České republiky na výstavě Expo 2025 v japonské Ósace hostil český pavilon mezinárodní konferenci „Kybernetická bezpečnost a ochrana dat“. Byli jsme u toho.','V rámci účasti České republiky na výstavě Expo 2025 v japonské Ósace hostil český pavilon mezinárodní konferenci „Kybernetická bezpečnost a ochrana dat“. Byli jsme u toho.','EXPO 2025','International Conference “Cybersecurity and Data Protection” has been held as part of the Czechia’s participation at the Expo 2025 Osaka, in Japan. We were there.','International Conference “Cybersecurity and Data Protection” has been held as part of the Czechia’s participation at the Expo 2025 Osaka, in Japan. We were there. Our strong competency in this field provided us a great opportunity for sharing knowledge, experiences and strengthening international cooperation among other.','2025-04-23','https://expo2025czechia.com/','https://expo2025czechia.com/','/images/czech-pavillon-expo-osaka-04-2025.jpg'),
(3,'elektromob','Elektromobilita s podporou NRB','Náš příspěvek k dosažení globálních cílů udržitelného rozvoje v oblasti podpory elektromobility nám pomohla financovat Národní rozvojová banka.','Náš příspěvek k dosažení globálních cílů udržitelného rozvoje v oblasti podpory elektromobility nám pomohla financovat Národní rozvojová banka.','Electromobility with NRB support','The National Development Bank helped us in funding our contribution to achieving the Global Sustainable Development Goals in the area of promoting electromobility.','The National Development Bank helped us in funding our contribution to achieving the Global Sustainable Development Goals in the area of promoting electromobility.','2025-04-30','https://www.idsa.cz/download/elektromobilita-nrb-idsa.pdf','https://www.idsa.cz/download/elektromobilita-nrb-idsa.pdf',''),
(4,'NIS2-2025','Novelizovaný ZoKB s NIS2 byl 25.5. schválen','Nový zákon o kybernetické bezpečnosti (ZoKB) implementuje požadavky EU směrnice NIS2 a přináší nové povinnosti, kontroly i sankce.','Nový zákon o kybernetické bezpečnosti (ZoKB) implementuje požadavky EU směrnice NIS2 a přináší nové povinnosti, kontroly i sankce. Proto i my těm organizacím, které využívají softwarové GRC řešení Zoty, poskytujeme již jeho novou verzi, která jim umožní se s těmito výzvami vypořádat.','The revised ZoKB with NIS2 was approved on 25 May','The new Cyber Security Act (in Czech: ZoKB) implements the requirements of the EU’s NIS2 Directive and introduces new obligations, controls and sanctions.','The new Cyber Security Act (in Czech: ZoKB) implements the requirements of the EU’s NIS2 Directive and introduces new obligations, controls and sanctions as well. Therefore, we are currently offering a new version of the Zoty to those organizations using this GRC software solution, to enable them to deal with these challenges.','2025-05-25','','',''),
(12,'GAP-Zoty','GAP analýza nZoKB s podporou Zoty','Zajistit shodu s požadavky nového ZoKB lze nejen s pomocí externích expertů, ale i s podporou nástroje Zoty, který pro tyto projekty nově poskytujeme zcela zdarma.','Zajistit shodu s požadavky nového ZoKB lze nejen s pomocí externích expertů, ale i s podporou nástroje Zoty, který pro tyto projekty nově poskytujeme zdarma.\r\nMá to nějaká „ale“?\r\nJediné omezení je časové. Jednoduše si řeknete, jak dlouho bude Vaše GAP analýza trvat a my Vám minimálně po tuto dobu poskytneme plné licence Zoty zcela zdarma. Zároveň si tak nástroj Zoty prakticky vyzkoušíte a můžete se pak rozhodnout, zda si jej pořídíte i pro podporu Vašeho nově nastaveného systému řízení rizik a aktiv ve shodě s nZoKB.','GAP analysis nZoKB with Zoty support','Compliance with the requirements of the new Cyber Security Act (in Czech: nZoKB) can be ensured not only with the help of external experts, but also with the support of the Zoty tool, which we now provide free of charge.','Compliance with the requirements of the new Cyber Security Act (in Czech: nZoKB) can be ensured not only with the help of external experts, but also with the support of the Zoty tool, which we now provide free of charge for these projects.\r\nIs there a catch?\r\nThe only limitation is time. Simply tell us how long your GAP analysis will take, and we will provide you with full Zoty licenses completely free of charge for at least that period. You will also be able to test the Zoty tool in practice and decide whether to purchase it to support your newly established ISMS in compliance with the nZoKB.','2025-09-05','','',''),
(13,'BPM-trends','Novinky a trendy ze světa procesního řízení','AI potřebuje procesy pro byznysový kontext. A procesy potřebují AI, aby fungovaly co nejlépe. Společně odemykají výkon, který přináší …','AI potřebuje procesy pro byznysový kontext. A procesy potřebují AI, aby fungovaly co nejlépe. Společně odemykají výkon, který přináší měřitelnou hodnotu. Příležitost, která se takto otevírá, je obrovská!\r\nNejen toto, ale i spousta další zajímavé inspirace zazněla na mezinárodní ARIS roadshow v nizozemském Amsterdamu 20.11.2025.','New trends in the World of the BPM','AI needs processes for business context. Processes need AI to operate at their best. Together, they unlock performance that delivers ...','AI needs processes for business context. Processes need AI to operate at their best. Together, they unlock performance that delivers measurable value, and the opportunity ahead is massive!\r\nThe international ARIS roadshow in Amsterdam on November 20, 2025 featured not only this, but also a bunch of other cool ideas.','2025-11-20','https://www.linkedin.com/pulse/aris-roadshow-amsterdam-i-harness-ai-power-process-sven-roeleven--4tyye?','https://www.linkedin.com/pulse/aris-roadshow-amsterdam-i-harness-ai-power-process-sven-roeleven--4tyye?','/images/aris-roadshow-amsterdam-2025.jpg'),
(14,'Roadshow26','ARIS Roadshow 2026','Místa konání a první termíny letošních ARIS roadshow jsou již zveřejněny. Vybírat můžete z řady atraktivních destinací po celém světě. A těšit se opět můžete na zajímavé spíkry a jejich inspirativní příspěvky.','Místa konání a první termíny letošních ARIS roadshow jsou již zveřejněny. Vybírat můžete z řady atraktivních destinací po celém světě. A těšit se opět můžete na zajímavé spíkry a jejich inspirativní příspěvky.\r\n\r\nAsi není překvapením, že nosným tématem letošního ročníku bude AI. Nepůjde však jen o vize budoucnosti. Uvidíte, jak přední organizace již dnes uvádějí své AI strategie do praxe a posouvají se za hranici pilotních projektů.\r\nUkážeme vám, jak vybudovat základy pro smysluplné praktické využití umělé inteligence a jak její zapojení do řízení byznys procesů a rizik přináší reálnou přidanou hodnotu.\r\n\r\nJste srdečně zváni!','ARIS Roadshow 2026','The locations and first dates of this year’s ARIS roadshows have already been announced. You can choose from a range of attractive destinations around the world. Once again, you can look forward to engaging speakers and the inspiring insights they will share.','The locations and first dates of this year’s ARIS roadshows have already been announced. You can choose from a range of attractive destinations around the world. Once again, you can look forward to engaging speakers and the inspiring insights they will share.\r\n\r\nIt will come as no surprise that AI will be the central theme this year. But this will not be about future visions alone. You will see how leading organizations are already putting their AI strategies into practice today, moving beyond pilot projects.\r\nWe will show you how to build the foundations for the meaningful practical use of artificial intelligence and how its integration into business process and risk management delivers real added value.\r\n\r\n\r\nYou are warmly invited!','2026-04-08','https://aris.com/events/aris-roadshows','https://aris.com/events/aris-roadshows',''),
(15,'ARIS-MQ-20','ARIS opět lídrem v novém Gartner reportu','ARIS byl v novém Gartner® Magic Quadrant™ pro platformy procesní inteligence označen opět za lídra.','Věříme, že toto ocenění od společnosti Gartner potvrzuje význam role ARISu při nasazování podnikové umělé inteligence v širokém měřítku. A zároveň odráží jeho silnou pozici při poskytování jednotné platformy pro process intelligence, která vytváří kontextovou vrstvu, na níž mohou organizace z žebříčku top 2000 globálních společností úspěšně nasazovat a škálovat agentní AI.','ARIS once again recognised as a Leader in Process Intelligence','ARIS recognised as a Leader in the new Gartner® Magic Quadrant™ for Process Intelligence Platforms.','We believe this recognition by Gartner reinforces ARIS’s role in enabling enterprise AI at scale and reflects our strength in delivering a single unified platform for process intelligence, providing the context layer on which G2000 organisations can successfully deploy and scale agentic AI.','2026-05-10','https://aris.com/resources/analyst-report-2026-gartner-magic-quadrant-for-process-intelligence/','https://aris.com/resources/analyst-report-2026-gartner-magic-quadrant-for-process-intelligence/',''),
(16,'AI-Act','AI Act vstupuje do praxe','Máte svoji AI pod kontrolou? Proč AI potřebuje více než jen dobrý model. Odpovědi na nové bezpečnostní výzvy nyní poskytuje také EU legislativa.','Od 2. srpna začala v EU platit další významná část pravidel AI Actu. Organizace tak postupně přecházejí od diskusí o možnostech umělé inteligence k mnohem praktičtější otázce: Víme vlastně, kde všude AI používáme, k čemu, nad jakými daty a s jakými riziky?\r\n\r\nPrávě zde se svět AI velmi přirozeně potkává s procesním řízením a řízením rizik. Bez znalosti procesů, odpovědností, používaných systémů, dat a souvisejících rizik se totiž AI governance buduje jen obtížně.\r\n\r\nDobrá zpráva? Na vytvoření systematického přístupu není pozdě. Červencová úprava AI Actu posunula část povinností pro vysoce rizikové AI systémy, ale transparentnost, odpovědnost a schopnost mít používání AI pod kontrolou se stávají aktuálním tématem už dnes.\r\n\r\nAI potřebuje nejen dobrý model. Potřebuje také dobře řízené procesy. A systémově ošetřená rizika.','AI Act enters practice.','Do you have your AI under control? Why AI needs more than a good model. EU legislation is now also addressing AI security challenges.','As of 2 August, another significant part of the EU AI Act has started to apply. Organizations are therefore gradually moving from discussions about the possibilities of artificial intelligence to a much more practical question: Do we actually know where we use AI, for what purposes, what data it works with, and what risks are involved?\r\n\r\nThis is exactly where the world of AI naturally meets process management and risk management. Without a clear understanding of processes, responsibilities, systems, data, and related risks, building effective AI governance is difficult.\r\n\r\nThe good news? It is not too late to establish a systematic approach. The July amendment to the AI Act postponed some obligations for high-risk AI systems, but transparency, accountability, and the ability to keep the use of AI under control are already becoming important topics today.\r\n\r\nAI needs more than a good model. It also needs well-managed processes. And systematically treated risks as well.','2026-08-03','','',''),
(19,'Agentic-AI','Agentní AI potřebuje procesní kontext','Jsou podniky připraveny na agentní AI? Nová studie ARIS a The Hackett Group ukazuje význam procesního kontextu pro bezpečné a efektivní nasazení AI.','Generativní AI byla v posledních letech pro většinu organizací především oblastí experimentování. Dalším krokem je agentní AI – autonomnější AI systémy schopné nejen poskytovat odpovědi, ale také samostatně vykonávat úlohy a podílet se na realizaci podnikových procesů.\r\n\r\nNová Process Context Study 2026, připravená společnostmi The Hackett Group a ARIS, se zaměřuje právě na otázku, nakolik jsou dnes podniky připraveny přejít od AI experimentů k nasazení AI agentů spolehlivě, bezpečně a ve větším měřítku.\r\n\r\nJedním z klíčových témat studie je process context – znalost toho, jak organizace skutečně funguje. Aby mohl AI agent bezpečně a správně jednat, nestačí mu pouze přístup k datům. Potřebuje rozumět také procesům, rolím, odpovědnostem, pravidlům a vzájemným vazbám.\r\n\r\nStudie se zaměřuje zejména na:\r\n\r\n- rozdíl mezi ambicemi podniků v oblasti agentní AI a jejich skutečnou připraveností,\r\n- význam porozumění reálnému fungování podniku pro úspěšné nasazení AI agentů,\r\n- vztah mezi procesním kontextem, AI governance a mírou autonomie AI,\r\n- faktory, které odlišují organizace již dosahující návratnosti investic do AI od ostatních.\r\n\r\nPrávě propojení procesního řízení a AI governance bude podle našeho názoru jedním z důležitých témat další fáze podnikové digitalizace. Čím více pravomocí budou firmy předávat AI agentům, tím důležitější bude mít přesně definované a řízené procesy, odpovědnosti, pravidla a kontrolní mechanismy.\r\n\r\nARIS v tomto kontextu poskytuje platformu pro zachycení, analýzu a řízení podnikových procesů a jejich souvislostí. Procesní model tak již není pouze dokumentací pro zaměstnance – může se stát důležitým zdrojem kontextu i pro budoucí AI řešení.\r\n\r\nVýsledky Process Context Study 2026 mají být oficiálně zveřejněny 29. září 2026.','Agentic AI needs process context','Are enterprises ready for Agentic AI? A new ARIS and The Hackett Group study highlights the importance of process context for safe and effective AI deployment.','For many organizations, generative AI has so far primarily been an area of experimentation. The next step is Agentic AI – more autonomous AI systems capable not only of providing answers, but also of performing tasks and participating directly in business processes.\r\n\r\nThe new Process Context Study 2026, developed by The Hackett Group and ARIS, focuses on how prepared organizations are to move beyond AI experimentation and deploy AI agents reliably, securely and at scale.\r\n\r\nOne of the central topics of the study is process context – understanding how the organization actually works. For an AI agent to act correctly and safely, access to data alone is not enough. It also needs to understand processes, roles, responsibilities, business rules and their relationships.\r\n\r\nThe study focuses in particular on:\r\n\r\n- the readiness gap emerging as enterprises move towards Agentic AI,\r\n- why understanding how the business actually works is critical to successfully deploying AI agents,\r\n- the relationship between process context, AI governance and greater autonomy,\r\n- what distinguishes organizations already seeing a return on their AI investments from the rest.\r\n\r\nThe combination of process management and AI governance is likely to become increasingly important as enterprises move into the next phase of AI adoption. The more autonomy organizations give to AI agents, the more important clearly defined and governed processes, responsibilities, rules and controls become.\r\n\r\nIn this context, ARIS provides a platform for capturing, analysing and governing business processes and their relationships. Process models can therefore become more than documentation for people – they can also provide valuable context for future AI solutions.\r\n\r\nThe Process Context Study 2026 is scheduled for official release on September 29, 2026.','2026-09-23','https://www.idsa.cz/download/the-process-context-study-2026-the-hackett-group–aris.pdf','https://www.idsa.cz/download/the-process-context-study-2026-the-hackett-group–aris.pdf',''),
(20,'Process-co','AI agenti zásadně promění fungování firem díky znalosti procesního kontextu','Rok 2027 se má stát zlomovým rokem, kdy agentní AI začne přinášet skutečné výsledky. Co je již dnes hlavním faktorem, který umožní AI agentům dosahovat firmám skutečnou přidanou hodnotu?','Podle nové studie společnosti Gartner se díky zvyšující se dostupnosti AI agentů konkurenční výhoda stále rychleji přesouvá od orchestrace agentů ke schopnosti zachycovat rozhodovací procesy a začleňovat znalost podnikových procesů do kontextové vrstvy, kterou AI agenti využívají.\r\n\r\nAI agenti potřebují víc než jen data. Potřebují znát kontext podnikových procesů.\r\n\r\nS tím, jak podniky směřují k autonomnějšímu využívání AI, se schopnost porozumět skutečnému fungování organizace stává jedním z klíčových předpokladů k úspěchu.\r\n\r\nVe své nejnovější studii Emerging Tech: AI Agents Will Reengineer Operations Through Business Process Context společnost Gartner předpovídá, že do roku 2028 bude více než 70 % systémů využívajících AI agenty pracovat s pamětí podnikových procesů (enterprise process memory) integrovanou do svých kontextových vrstev. Hlavním důvodem bude potřeba zvýšit míru autonomie těchto systémů a omezit závislost na průběžném zásahu člověka. V roce 2026 přitom tento podíl činil méně než 10 %.\r\n\r\nPodle našeho názoru výzkum společnosti Gartner poukazuje na tyto zásadní trendy:\r\n•	Rostoucí význam procesního kontextu: Porozumění podnikovým procesům, rozhodnutím a výjimkám se stává zásadním zdrojem konkurenční výhody.\r\n•	Posun za hranice automatizace úloh: AI agenti využívají provozní znalosti k transformaci pracovních workflow a dosahování lepších obchodních výsledků.\r\n•	Řízení a governance: Zachycování lidských zkušeností a provozních znalostí vyžaduje důsledné zabezpečení, vymezení odpovědnosti a compliance.\r\n•	Průběžná optimalizace procesů: Dynamický kontext provozních činností napomáhá organizacím průběžně zlepšovat jejich každodenní fungování.\r\n\r\nJsme přesvědčeni, že další etapu využívání AI v podnicích nebude určovat počet nasazených AI agentů, ale skutečná hodnota, kterou podnikům agenti přinesou. Základem je zde procesní kontext, který umožní AI agentům fungovat efektivně, odpovědně a škálovatelně.\r\n\r\nRok 2027 by měl být zlomovým rokem, kdy AI začne přinášet opravdové výsledky. A procesní kontext bude konkrétní cestou, jak tohoto ambiciózního cíle dosáhnout.','AI agents will reengineer operations through business process context','The year 2027 is set to be a turning point, when agentic AI begins to deliver real results. What is already a key factor today that will enable AI agents to provide genuine added value to companies?','According to a new report from Gartner, as agentic components commoditize, competitive advantage shifts from orchestration to capturing decision traces and embedding business processes in the context layer for agents.\r\n\r\nAI agents need more than data. They need business process context. \r\n\r\nAs enterprises move toward autonomous AI, the ability to understand how a business actually operates is becoming critical to success. \r\n\r\nIn new research, Emerging Tech: AI Agents Will Reengineer Operations Through Business Process Context, Gartner predicts that by 2028, over 70% of AI agent systems will use enterprise process memory in their context layers, driven by the need for increased autonomy and reduced reliance on humans in the loop, up from less than 10% in 2026. \r\n\r\nWe believe that this Gartner research highlights: \r\n•	The growing value of process context: Understanding business processes, decisions and exceptions is becoming a critical source of competitive differentiation. \r\n•	Moving beyond task automation: AI agents can use operational knowledge to redesign workflows and improve business outcomes. \r\n•	Governance and control: Capturing human expertise and operational knowledge requires robust security, compliance and accountability. \r\n•	Continuous process reinvention: Dynamic operational context can help enterprises continuously improve the way work gets done. \r\n\r\nWe believe the next phase of enterprise AI will be defined not by how many agents organizations deploy, but by the business value those agents deliver. \r\n\r\nAnd that starts with giving AI the process context it needs to operate effectively, responsibly and at scale. \r\n2027 is the year AI needs to deliver. Process context is how you make it happen.','2026-12-09','https://aris.com/resources/gartner-emerging-tech-ai-agents-will-reengineer-operations','https://aris.com/resources/gartner-emerging-tech-ai-agents-will-reengineer-operations','');
/*!40000 ALTER TABLE `news` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Texts for search engines (admin page SEO)
--

CREATE TABLE IF NOT EXISTS `seo_pages` (
  `page` varchar(64) NOT NULL,
  `lang` char(2) NOT NULL,
  `title` varchar(255) NOT NULL DEFAULT '',
  `description` varchar(500) NOT NULL DEFAULT '',
  `hidden` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`page`, `lang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

CREATE TABLE IF NOT EXISTS `seo_settings` (
  `name` varchar(32) NOT NULL,
  `value` varchar(255) NOT NULL,
  PRIMARY KEY (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Table structure for table `admin_users`
-- (not dropped on import, so existing accounts are kept)
--

CREATE TABLE IF NOT EXISTS `admin_users` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `username` varchar(64) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `last_login_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_czech_ci;

--
-- Table structure for tables `subscribers` and `news_deliveries`
-- (not dropped on import, so existing subscribers are kept)
--

CREATE TABLE IF NOT EXISTS `subscribers` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `email` varchar(254) NOT NULL,
  `lang` char(2) NOT NULL DEFAULT 'cs',
  `token` char(32) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `unsubscribed_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `token` (`token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

CREATE TABLE IF NOT EXISTS `news_deliveries` (
  `news_id` int(10) NOT NULL,
  `subscriber_id` int(10) NOT NULL,
  `processed_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `error` varchar(500) DEFAULT NULL,
  PRIMARY KEY (`news_id`,`subscriber_id`),
  KEY `subscriber_id` (`subscriber_id`),
  CONSTRAINT `news_deliveries_news` FOREIGN KEY (`news_id`) REFERENCES `news` (`id`) ON DELETE CASCADE,
  CONSTRAINT `news_deliveries_subscriber` FOREIGN KEY (`subscriber_id`) REFERENCES `subscribers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Table structure for table `subscription_requests`
-- (not dropped on import, so existing sign-ups are kept)
--

CREATE TABLE IF NOT EXISTS `subscription_requests` (
  `email` varchar(254) NOT NULL,
  `lang` char(2) NOT NULL DEFAULT 'cs',
  `token` char(32) NOT NULL,
  `ip` varchar(45) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `confirmed_at` datetime DEFAULT NULL,
  PRIMARY KEY (`email`),
  UNIQUE KEY `token` (`token`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping events for database 'idsacz'
--

--
-- Dumping routines for database 'idsacz'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-12-28 14:35:55
