-- My Career Dream: career guide content
-- Safe to run more than once on MariaDB 10.4+.

ALTER TABLE careers
  ADD COLUMN IF NOT EXISTS slug VARCHAR(120) NULL AFTER career_id,
  ADD COLUMN IF NOT EXISTS summary VARCHAR(255) NULL,
  ADD COLUMN IF NOT EXISTS duties TEXT NULL,
  ADD COLUMN IF NOT EXISTS skills TEXT NULL,
  ADD COLUMN IF NOT EXISTS training TEXT NULL,
  ADD COLUMN IF NOT EXISTS institutions TEXT NULL,
  ADD COLUMN IF NOT EXISTS salary_range VARCHAR(120) NULL,
  ADD COLUMN IF NOT EXISTS demand VARCHAR(120) NULL,
  ADD COLUMN IF NOT EXISTS guide_updated TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;

-- Existing careers
UPDATE careers SET
  slug = 'doctor',
  summary = 'Diagnose, treat, and prevent illness as a medical doctor.',
  description = 'Doctors examine patients, order tests, make diagnoses, and prescribe treatment. In Kenya they work in hospitals, clinics, county health facilities, and private practice. The path is long and competitive, but it leads to one of the most trusted professions.',
  required_subjects = 'Biology, Chemistry, Mathematics or Physics, English, Kiswahili',
  duties = 'Examine patients and take medical histories\nOrder and interpret laboratory tests and imaging\nDiagnose conditions and prescribe treatment\nPerform minor procedures and assist in surgery\nCounsel patients and families on prevention\nKeep accurate medical records',
  skills = 'Clinical reasoning\nCommunication\nEmpathy\nAttention to detail\nTeamwork\nResilience',
  training = 'Bachelor of Medicine and Bachelor of Surgery (MBBS), about 6 years\nOne-year internship in an approved hospital\nRegistration with the Kenya Medical Practitioners and Dentists Council\nOptional specialist training of 3 to 5 years',
  institutions = 'University of Nairobi\nMoi University\nKenyatta University\nMount Kenya University',
  salary_range = 'KES 80,000 - 350,000 per month',
  demand = 'High, especially in counties and public hospitals'
WHERE career_name = 'Doctor';

UPDATE careers SET
  slug = 'engineer',
  summary = 'Design, build, and maintain safe infrastructure and machines.',
  description = 'Engineers solve practical problems using science and mathematics. In Kenya they work on roads, bridges, buildings, water systems, energy, and manufacturing. The profession is broad, so learners can specialise in civil, mechanical, electrical, or other fields.',
  required_subjects = 'Mathematics, Physics, Chemistry, English, Kiswahili',
  duties = 'Study project requirements and prepare designs\nCalculate loads, materials, and costs\nSupervise construction, installation, or maintenance\nInspect works for safety and quality\nPrepare technical reports and drawings\nWork with contractors and public agencies',
  skills = 'Problem solving\nMathematics\nSpatial reasoning\nProject management\nCommunication\nAttention to detail',
  training = 'Bachelor of Engineering (BEng), 5 years\nAttachments and graduate training\nRegistration with the Engineers Board of Kenya\nSpecialist master degree is optional',
  institutions = 'University of Nairobi\nJKUAT\nMoi University\nKenyatta University\nTechnical University of Kenya',
  salary_range = 'KES 60,000 - 250,000 per month',
  demand = 'Steady, with strong demand in infrastructure, energy, and water'
WHERE career_name = 'Engineer';

UPDATE careers SET
  slug = 'pilot',
  summary = 'Fly aircraft safely for passengers, cargo, or specialised missions.',
  description = 'Pilots plan flights, check weather and aircraft systems, and control aircraft from take-off to landing. Training is expensive and highly regulated. In Kenya, most pilots train privately or through aviation schools before building flight hours.',
  required_subjects = 'Mathematics, Physics, English, Geography, Kiswahili',
  duties = 'Prepare flight plans and check weather\nInspect aircraft before departure\nCommunicate with air traffic control\nFly and navigate the aircraft\nMonitor systems and handle emergencies\nComplete flight records and reports',
  skills = 'Concentration\nQuick decision making\nCommunication\nMathematics\nDiscipline\nCalmness under pressure',
  training = 'Private Pilot Licence (PPL)\nCommercial Pilot Licence (CPL) with about 200 flight hours\nInstrument rating and type training\nMedical certification and licensing by the Kenya Civil Aviation Authority',
  institutions = 'Kenya School of Flying\nEast African School of Aviation\nWilson Airport flying schools\nApproved aviation training organisations',
  salary_range = 'KES 150,000 - 600,000 per month',
  demand = 'Competitive, with demand linked to airlines, cargo, and charter services'
WHERE career_name = 'Pilot';

UPDATE careers SET
  slug = 'nurse',
  summary = 'Care for patients and support their recovery in hospitals and communities.',
  description = 'Nurses are the backbone of health care. They monitor patients, give medication, support doctors, and educate families. Kenyan nurses work in hospitals, clinics, schools, community health programmes, and private homes.',
  required_subjects = 'Biology, Chemistry, Mathematics or Physics, English, Kiswahili',
  duties = 'Assess and monitor patients\nGive medication and treatment as prescribed\nClean and dress wounds\nSupport doctors during procedures\nEducate patients and families\nRecord care and report changes',
  skills = 'Caring\nCommunication\nObservation\nTeamwork\nPatience\nEmotional strength',
  training = 'Bachelor of Science in Nursing, 4 years, or Diploma in Nursing, 3 years\nClinical internship\nRegistration with the Nursing Council of Kenya\nSpecialist training is optional',
  institutions = 'Kenya Medical Training College\nUniversity of Nairobi\nKenyatta University\nMoi University',
  salary_range = 'KES 40,000 - 120,000 per month',
  demand = 'High, especially in public hospitals and rural counties'
WHERE career_name = 'Nurse';

UPDATE careers SET
  slug = 'architect',
  summary = 'Design buildings and spaces that are safe, useful, and beautiful.',
  description = 'Architects turn ideas into building designs. They balance appearance, cost, safety, and the needs of the people who will use the space. In Kenya they work on homes, schools, offices, hospitals, and public projects.',
  required_subjects = 'Mathematics, Physics, Art or Design, English, Kiswahili',
  duties = 'Meet clients and study their needs\nSketch and develop building designs\nPrepare technical drawings and models\nCoordinate with engineers and contractors\nApply building codes and planning rules\nInspect work on site',
  skills = 'Creativity\nDrawing\nSpatial reasoning\nCommunication\nProblem solving\nAttention to detail',
  training = 'Bachelor of Architecture, 5 years\nProfessional practice and internship\nRegistration with the Board of Registration of Architects and Quantity Surveyors\nMaster degree is optional',
  institutions = 'University of Nairobi\nJKUAT\nTechnical University of Kenya\nKenyatta University',
  salary_range = 'KES 60,000 - 250,000 per month',
  demand = 'Moderate to high, driven by housing and urban development'
WHERE career_name = 'Architect';

UPDATE careers SET
  slug = 'ict-specialist',
  summary = 'Support, secure, and improve computer systems and networks.',
  description = 'ICT specialists keep organisations running by managing networks, systems, data, and user support. The role is broad and can lead to cybersecurity, cloud, networking, or systems administration.',
  required_subjects = 'Mathematics, Physics or Chemistry, English, Kiswahili, Computer Studies or Business Studies',
  duties = 'Install and maintain hardware and software\nManage networks and user accounts\nProtect systems from security threats\nTroubleshoot technical problems\nBack up data and support recovery\nTrain staff on safe computer use',
  skills = 'Problem solving\nLogical thinking\nCommunication\nPatience\nAttention to detail\nContinuous learning',
  training = 'Bachelor of Science in Information Technology or Computer Science, 4 years\nDiploma in ICT, 2 to 3 years\nIndustry certifications such as CompTIA, Cisco, or Microsoft\nInternship or helpdesk experience',
  institutions = 'University of Nairobi\nJKUAT\nKenyatta University\nTechnical University of Kenya\nStrathmore University',
  salary_range = 'KES 50,000 - 200,000 per month',
  demand = 'High, with strong growth in cybersecurity and cloud services'
WHERE career_name = 'ICT Specialist';

UPDATE careers SET
  slug = 'scientist',
  summary = 'Investigate natural and physical phenomena through research and experiments.',
  description = 'Scientists ask questions, design experiments, and analyse evidence. In Kenya they work in laboratories, universities, research institutes, agriculture, health, and environmental agencies.',
  required_subjects = 'Biology, Chemistry, Physics, Mathematics, English',
  duties = 'Design and run experiments\nCollect and analyse samples and data\nRecord results accurately\nWrite reports and research papers\nMaintain laboratory equipment\nFollow safety and ethical standards',
  skills = 'Curiosity\nAnalytical thinking\nMathematics\nPatience\nAccuracy\nScientific writing',
  training = 'Bachelor of Science in a science field, 4 years\nMaster degree for research roles\nPhD for senior research and university positions\nLaboratory internships',
  institutions = 'University of Nairobi\nKenyatta University\nJKUAT\nEgerton University\nMaseno University',
  salary_range = 'KES 45,000 - 150,000 per month',
  demand = 'Moderate, with growth in health, agriculture, and climate research'
WHERE career_name = 'Scientist';

UPDATE careers SET
  slug = 'teacher',
  summary = 'Guide learners through knowledge, skills, and character.',
  description = 'Teachers plan lessons, assess learners, and support their growth. In Kenya they work in primary and secondary schools, colleges, and private institutions. Teaching is a strong path for people who enjoy explaining ideas and working with young people.',
  required_subjects = 'English, Kiswahili, Mathematics, subject specialisation, Education',
  duties = 'Prepare schemes of work and lesson plans\nTeach and assess learners\nMark examinations and give feedback\nMaintain classroom discipline\nCommunicate with parents and guardians\nSupport co-curricular activities',
  skills = 'Communication\nPatience\nLeadership\nOrganisation\nCreativity\nSubject knowledge',
  training = 'Bachelor of Education, 4 years, or a degree plus Postgraduate Diploma in Education\nTeaching practice\nRegistration with the Teachers Service Commission\nContinuous professional development',
  institutions = 'Kenyatta University\nUniversity of Nairobi\nMoi University\nMaseno University\nKenya Methodist University',
  salary_range = 'KES 30,000 - 100,000 per month',
  demand = 'High, but placement depends on subject combinations and county needs'
WHERE career_name = 'Teacher';

UPDATE careers SET
  slug = 'lawyer',
  summary = 'Advise clients and represent them in legal matters.',
  description = 'Lawyers interpret the law, prepare documents, negotiate, and represent clients in court. In Kenya they work in law firms, companies, government, civil society, and private practice.',
  required_subjects = 'English, Kiswahili, History, Government or Social Studies, Mathematics',
  duties = 'Research laws and past cases\nAdvise clients on their rights and options\nDraft contracts, agreements, and court documents\nRepresent clients in court or negotiations\nReview evidence and prepare arguments\nKeep confidential client records',
  skills = 'Reading\nWriting\nArgument\nResearch\nPublic speaking\nIntegrity',
  training = 'Bachelor of Laws (LLB), 4 years\nKenya School of Law, about 1 year\nPupillage in a law firm\nAdmission to the Bar by the Law Society of Kenya',
  institutions = 'University of Nairobi\nKenyatta University\nMoi University\nStrathmore University\nCatholic University of Eastern Africa',
  salary_range = 'KES 50,000 - 300,000 per month',
  demand = 'Competitive, with opportunities in corporate, public, and human rights law'
WHERE career_name = 'Lawyer';

UPDATE careers SET
  slug = 'accountant',
  summary = 'Record, report, and manage money for organisations and clients.',
  description = 'Accountants keep financial records accurate and help organisations make sound decisions. In Kenya they work in companies, banks, NGOs, government, and accounting firms.',
  required_subjects = 'Mathematics, Business Studies, Economics, English, Kiswahili',
  duties = 'Record daily financial transactions\nPrepare financial statements and reports\nReconcile bank and supplier accounts\nPrepare tax returns and budgets\nSupport audits and internal controls\nAdvise management on costs and cash flow',
  skills = 'Numeracy\nAccuracy\nIntegrity\nOrganisation\nAnalysis\nCommunication',
  training = 'Bachelor of Commerce or Business degree, 4 years\nCPA qualification through KASNEB\nPractical experience in accounting\nRegistration with ICPAK for professional status',
  institutions = 'University of Nairobi\nKenyatta University\nStrathmore University\nJKUAT\nKCA University',
  salary_range = 'KES 40,000 - 200,000 per month',
  demand = 'High, across private companies, NGOs, and public entities'
WHERE career_name = 'Accountant';

UPDATE careers SET
  slug = 'journalist',
  summary = 'Report news, investigate issues, and inform the public.',
  description = 'Journalists gather and verify information, then present it clearly through print, radio, television, or online media. The work requires curiosity, ethics, and the ability to meet deadlines.',
  required_subjects = 'English, Kiswahili, History, Government, Social Studies',
  duties = 'Research stories and verify facts\nInterview sources and attend events\nWrite and edit news reports\nRecord audio or video for broadcasts\nFollow media law and ethics\nPublish across digital platforms',
  skills = 'Writing\nCuriosity\nListening\nResearch\nPublic speaking\nEthics',
  training = 'Diploma or Bachelor degree in Journalism or Media Studies\nInternship in a newsroom\nTraining in digital and data journalism\nRegistration with the Media Council of Kenya',
  institutions = 'University of Nairobi\nKenyatta University\nMoi University\nDaystar University\nKenya Institute of Mass Communication',
  salary_range = 'KES 35,000 - 150,000 per month',
  demand = 'Moderate, with growth in digital and community media'
WHERE career_name = 'Journalist';

UPDATE careers SET
  slug = 'entrepreneur',
  summary = 'Build and run a business that solves a real problem.',
  description = 'Entrepreneurs identify opportunities, organise resources, and take calculated risks. In Kenya this can range from a small shop to a technology startup. Success depends on a useful product, good financial discipline, and persistence.',
  required_subjects = 'Business Studies, Mathematics, English, Economics, Kiswahili',
  duties = 'Identify a market need\nPlan products, pricing, and operations\nRaise or manage start-up capital\nHire and lead a team\nTrack sales, costs, and profit\nAdapt to customer feedback and competition',
  skills = 'Creativity\nLeadership\nFinancial discipline\nSelling\nResilience\nProblem solving',
  training = 'Business or entrepreneurship degree or diploma\nShort courses in finance, marketing, and management\nMentorship and business incubators\nPractical experience through small ventures',
  institutions = 'University of Nairobi\nKenyatta University\nStrathmore University\nJKUAT\nKenya Institute of Management',
  salary_range = 'Variable; depends on the business',
  demand = 'Open-ended; strong opportunities in services, agriculture, and technology'
WHERE career_name = 'Entrepreneur';

UPDATE careers SET
  slug = 'artist',
  summary = 'Create visual work that communicates ideas and emotion.',
  description = 'Artists produce paintings, illustrations, sculptures, digital art, and design work. In Kenya they work in galleries, advertising, media, education, and freelance practice.',
  required_subjects = 'Art and Design, Creative Arts, English, Kiswahili, Mathematics',
  duties = 'Develop ideas and sketches\nCreate artworks using chosen materials\nPrepare work for exhibitions or clients\nPromote work online and in galleries\nManage commissions and deadlines\nProtect and document original work',
  skills = 'Creativity\nDrawing\nObservation\nPatience\nMarketing\nAttention to detail',
  training = 'Diploma or Bachelor degree in Fine Art or Design\nPortfolio development\nApprenticeships with practising artists\nShort courses in digital design',
  institutions = 'Kenyatta University\nUniversity of Nairobi\nTechnical University of Kenya\nBuruburu Institute of Fine Arts',
  salary_range = 'KES 25,000 - 120,000 per month',
  demand = 'Moderate, with growth in digital art and creative industries'
WHERE career_name = 'Artist';

UPDATE careers SET
  slug = 'athlete',
  summary = 'Train and compete in sport at a high level.',
  description = 'Athletes train consistently, compete in events, and work with coaches and medical teams. Kenya has a strong distance-running tradition, but athletes also compete in football, rugby, basketball, and other sports.',
  required_subjects = 'Physical Education, Biology, English, Kiswahili, Mathematics',
  duties = 'Follow a structured training programme\nCompete in local and international events\nMaintain physical conditioning and nutrition\nWork with coaches and physiotherapists\nManage recovery and injury prevention\nRepresent a club, county, or country',
  skills = 'Discipline\nEndurance\nTeamwork\nGoal setting\nResilience\nFocus',
  training = 'Join a registered sports club or academy\nWork with a qualified coach\nSports science or physical education studies are useful\nCompete in county and national events',
  institutions = 'Kenyatta University\nUniversity of Nairobi\nMoi University\nNational sports academies and athletics camps',
  salary_range = 'Variable; depends on competitions and sponsorship',
  demand = 'Competitive; performance and sponsorship determine opportunities'
WHERE career_name = 'Athlete';

UPDATE careers SET
  slug = 'musician',
  summary = 'Create, perform, and produce music for audiences.',
  description = 'Musicians compose, perform, record, and teach music. In Kenya they work as performers, session artists, producers, worship leaders, and music teachers.',
  required_subjects = 'Music, Creative Arts, English, Kiswahili, Mathematics',
  duties = 'Practise voice or instruments\nCompose and arrange songs\nPerform live and in recordings\nWork with producers and sound engineers\nPromote music online and at events\nManage contracts and royalties',
  skills = 'Musical ability\nCreativity\nDiscipline\nStage presence\nCollaboration\nListening',
  training = 'Diploma or Bachelor degree in Music\nPrivate lessons and graded music exams\nStudio and performance experience\nShort courses in music production',
  institutions = 'Kenyatta University\nUniversity of Nairobi\nMoi University\nAfrica Nazarene University',
  salary_range = 'KES 25,000 - 150,000 per month',
  demand = 'Variable; live events, streaming, and teaching create opportunities'
WHERE career_name = 'Musician';

UPDATE careers SET
  slug = 'chef',
  summary = 'Prepare food and lead kitchen teams in hotels and restaurants.',
  description = 'Chefs plan menus, cook food, manage kitchens, and maintain hygiene standards. In Kenya they work in hotels, restaurants, lodges, hospitals, schools, and catering businesses.',
  required_subjects = 'Home Science, Food and Nutrition, Mathematics, English, Kiswahili',
  duties = 'Plan menus and estimate food costs\nPrepare and cook dishes\nSupervise kitchen staff\nMaintain food safety and hygiene\nManage stock and reduce waste\nTrain junior cooks',
  skills = 'Cooking\nCreativity\nHygiene\nTeamwork\nTime management\nPressure handling',
  training = 'Diploma or certificate in Culinary Arts or Food Production\nApprenticeship in a professional kitchen\nFood safety certification\nSpecialisation in pastry, cuisine, or catering',
  institutions = 'Kenya Utalii College\nNairobi Technical Training Institute\nKenya Institute of Management\nPrivate culinary schools',
  salary_range = 'KES 30,000 - 120,000 per month',
  demand = 'High in hotels, tourism, and catering'
WHERE career_name = 'Chef';

-- Unique slug index, added only when missing
SET @has_slug_index := (
  SELECT COUNT(*) FROM information_schema.statistics
  WHERE table_schema = DATABASE() AND table_name = 'careers' AND index_name = 'uq_careers_slug'
);
SET @slug_sql := IF(@has_slug_index = 0,
  'ALTER TABLE careers ADD UNIQUE KEY uq_careers_slug (slug)',
  'SELECT 1'
);
PREPARE slug_stmt FROM @slug_sql;
EXECUTE slug_stmt;
DEALLOCATE PREPARE slug_stmt;

-- New, more specific careers
INSERT INTO careers
  (slug, career_name, pathway, summary, description, required_subjects, duties, skills, training, institutions, salary_range, demand)
VALUES
  ('software-engineer', 'Software Engineer', 'STEM',
   'Build and maintain software that people and businesses use every day.',
   'Software engineers design, code, test, and improve applications, websites, and systems. In Kenya they work in technology companies, banks, startups, NGOs, and remote teams around the world.',
   'Mathematics, Physics or Chemistry, English, Kiswahili, Computer Studies',
   'Gather requirements with users and teams\nWrite clean, tested code\nBuild and connect databases and APIs\nFix bugs and improve performance\nReview code with other developers\nDeploy and monitor applications',
   'Programming\nLogical thinking\nProblem solving\nTeamwork\nCommunication\nContinuous learning',
   'Bachelor of Science in Computer Science or Software Engineering, 4 years\nDiploma or intensive coding bootcamp\nPortfolio of real projects\nInternship or junior developer experience',
   'University of Nairobi\nJKUAT\nStrathmore University\nKenyatta University\nMoringa School',
   'KES 70,000 - 300,000 per month',
   'Very high, including remote work'),
  ('data-analyst', 'Data Analyst', 'STEM',
   'Turn data into clear insights that guide decisions.',
   'Data analysts collect, clean, and study data to answer practical questions. In Kenya they work in finance, health, agriculture, retail, government, and technology.',
   'Mathematics, Statistics, Computer Studies, English, Economics or Business Studies',
   'Collect and clean data\nBuild charts, dashboards, and reports\nIdentify trends and patterns\nExplain findings to decision makers\nCheck data quality and accuracy\nSupport planning and performance tracking',
   'Numeracy\nExcel or spreadsheets\nSQL\nStatistics\nCommunication\nAttention to detail',
   'Bachelor degree in Statistics, Mathematics, Economics, or Data Science\nDiploma or certificate in data analytics\nPortfolio projects with real datasets\nTools such as Excel, SQL, Power BI, or Python',
   'University of Nairobi\nJKUAT\nStrathmore University\nKenyatta University\nMoringa School',
   'KES 60,000 - 250,000 per month',
   'High, across private and public sectors'),
  ('pharmacist', 'Pharmacist', 'STEM',
   'Prepare, dispense, and advise on medicines safely.',
   'Pharmacists manage medicines, advise patients and health workers, and ensure safe use. In Kenya they work in hospitals, retail pharmacies, wholesalers, regulatory bodies, and industry.',
   'Biology, Chemistry, Mathematics or Physics, English, Kiswahili',
   'Dispense medicines accurately\nAdvise patients on dosage and side effects\nCheck prescriptions for safety\nManage medicine stock and records\nMonitor drug quality and storage\nSupport public health programmes',
   'Accuracy\nChemistry\nCommunication\nEthics\nOrganisation\nAttention to detail',
   'Bachelor of Pharmacy, 4 years\nInternship and licensure\nRegistration with the Pharmacy and Poisons Board\nSpecialist or postgraduate training is optional',
   'University of Nairobi\nKenyatta University\nMoi University\nMount Kenya University',
   'KES 60,000 - 200,000 per month',
   'High in hospitals, retail, and regulation'),
  ('clinical-officer', 'Clinical Officer', 'STEM',
   'Diagnose and treat patients as part of the frontline health team.',
   'Clinical officers provide medical care in hospitals, clinics, and health centres. They are especially important in county health services and rural areas.',
   'Biology, Chemistry, Mathematics or Physics, English, Kiswahili',
   'Take histories and examine patients\nDiagnose common conditions\nPrescribe and administer treatment\nPerform minor procedures\nRefer complex cases to doctors\nKeep clinical records',
   'Clinical reasoning\nCommunication\nEmpathy\nTeamwork\nDecision making\nResilience',
   'Diploma in Clinical Medicine and Surgery, 3 years\nInternship in an approved facility\nRegistration with the Clinical Officers Council\nHigher diploma or degree for specialisation',
   'Kenya Medical Training College\nKenya Methodist University\nMount Kenya University\nUzima University',
   'KES 45,000 - 120,000 per month',
   'High, especially in county health facilities'),
  ('agricultural-officer', 'Agricultural Officer', 'STEM',
   'Help farmers improve food production and manage land well.',
   'Agricultural officers advise farmers, run extension programmes, and support crop and livestock production. In Kenya they work with county governments, research institutes, agribusinesses, and NGOs.',
   'Biology, Agriculture, Chemistry, Mathematics, English',
   'Advise farmers on crops, livestock, and soil\nRun training and field demonstrations\nMonitor pests and diseases\nPromote sustainable farming methods\nCollect production data\nLink farmers to markets and inputs',
   'Agriculture\nCommunication\nObservation\nProblem solving\nCommunity work\nPlanning',
   'Diploma or Bachelor degree in Agriculture or Agricultural Extension\nField attachment\nRegistration with the relevant professional body\nSpecialisation in crops, livestock, or agribusiness',
   'Egerton University\nUniversity of Nairobi\nJKUAT\nMoi University\nMaseno University',
   'KES 40,000 - 120,000 per month',
   'High, with food security and climate-smart agriculture'),
  ('electrician', 'Electrician', 'STEM',
   'Install, maintain, and repair electrical systems safely.',
   'Electricians work on homes, businesses, factories, and power systems. In Kenya the trade is regulated, and certification improves employment and safety.',
   'Mathematics, Physics, Technical Drawing, English, Kiswahili',
   'Read electrical drawings and plans\nInstall wiring, sockets, and equipment\nTest circuits and find faults\nRepair or replace faulty parts\nFollow safety and building rules\nKeep tools and work records',
   'Practical problem solving\nMathematics\nSafety awareness\nPrecision\nPatience\nCustomer service',
   'Artisan or diploma course in Electrical Installation\nNITA trade tests Grade III to Grade I\nApprenticeship with a licensed electrician\nRegistration and licensing where required',
   'Nairobi Technical Training Institute\nKabete National Polytechnic\nRift Valley Technical Training Institute\nNITA centres',
   'KES 30,000 - 100,000 per month',
   'High, especially in construction and renewable energy'),
  ('quantity-surveyor', 'Quantity Surveyor', 'STEM',
   'Estimate and control the cost of construction projects.',
   'Quantity surveyors calculate materials, labour, and costs for buildings and infrastructure. They help clients get value for money and keep projects within budget.',
   'Mathematics, Physics, Economics or Business Studies, English, Kiswahili',
   'Prepare cost estimates and bills of quantities\nMeasure work on site\nCompare contractor tenders\nTrack project costs and variations\nPrepare payment certificates\nAdvise on contracts and procurement',
   'Numeracy\nMeasurement\nAnalysis\nNegotiation\nOrganisation\nAttention to detail',
   'Bachelor of Quantity Surveying, 4 years\nInternship and professional practice\nRegistration with the Board of Registration of Architects and Quantity Surveyors\nMembership of professional bodies',
   'University of Nairobi\nJKUAT\nTechnical University of Kenya\nKenyatta University',
   'KES 60,000 - 250,000 per month',
   'High in construction and public infrastructure'),
  ('solar-technician', 'Solar Technician', 'STEM',
   'Install and maintain solar power systems for homes and businesses.',
   'Solar technicians design, install, and service solar panels, batteries, and inverters. The role is growing as Kenya expands renewable energy, especially off-grid.',
   'Mathematics, Physics, Technical Drawing, English, Kiswahili',
   'Assess sites and energy needs\nInstall panels, batteries, and inverters\nTest and commission systems\nDiagnose and repair faults\nExplain system use to clients\nFollow electrical safety standards',
   'Practical problem solving\nElectrical knowledge\nSafety awareness\nCustomer service\nPrecision\nPlanning',
   'Diploma or certificate in Electrical or Solar Installation\nNITA trade certification\nManufacturer or short technical courses\nApprenticeship with an installer',
   'Kabete National Polytechnic\nNairobi Technical Training Institute\nNITA centres\nPrivate solar training schools',
   'KES 30,000 - 100,000 per month',
   'Very high, with growth in renewable energy')
ON DUPLICATE KEY UPDATE
  career_name = VALUES(career_name),
  pathway = VALUES(pathway),
  summary = VALUES(summary),
  description = VALUES(description),
  required_subjects = VALUES(required_subjects),
  duties = VALUES(duties),
  skills = VALUES(skills),
  training = VALUES(training),
  institutions = VALUES(institutions),
  salary_range = VALUES(salary_range),
  demand = VALUES(demand);
