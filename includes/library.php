<?php
declare(strict_types=1);

$sources = [
    'ivf' => ['ASRM ReproductiveFacts guide to IVF', 'https://www.reproductivefacts.org/patient-journeys/in-vitro-fertilization-treatment/'],
    'iui' => ['ASRM patient guide to IUI', 'https://www.reproductivefacts.org/news-and-publications/patient-fact-sheets-and-booklets/documents/fact-sheets-and-info-booklets/intrauterine-insemination-iui/'],
    'icsi' => ['ASRM patient guide to ICSI', 'https://www.reproductivefacts.org/news-and-publications/patient-fact-sheets-and-booklets/documents/fact-sheets-and-info-booklets/what-is-intracytoplasmic-sperm-injection-icsi/'],
    'evaluation' => ['ASRM guidance on fertility evaluation', 'https://www.asrm.org/practice-guidance/practice-committee-documents/fertility-evaluation-of-infertile-women-a-committee-opinion-2026'],
    'preconception' => ['NHS guide to planning a pregnancy', 'https://www.nhs.uk/pregnancy/trying-for-a-baby/trying-to-get-pregnant/'],
    'age' => ['ASRM guide to age and fertility', 'https://www.reproductivefacts.org/news-and-publications/patient-factsheets-and-booklets/documents/fact-sheets-and-info-booklets/does-myage-affect-my-fertility/'],
    'antenatal' => ['NHS guide to antenatal visits', 'https://www.nhs.uk/pregnancy/your-pregnancy-care/your-antenatal-care-and-appointments/'],
    'ultrasound' => ['NHS guide to pregnancy ultrasound', 'https://www.nhs.uk/pregnancy/your-pregnancy-care/ultrasound-scans/'],
    'growth' => ['RCOG guide to fetal growth', 'https://www.rcog.org.uk/for-the-public/browse-our-patient-information/having-a-small-baby/'],
    'pcos' => ['NHS guide to PCOS', 'https://www.nhs.uk/conditions/polycystic-ovary-syndrome-pcos/'],
    'endometriosis' => ['NHS guide to endometriosis', 'https://www.nhs.uk/conditions/endometriosis/'],
    'cysts' => ['NHS guide to ovarian cysts', 'https://www.nhs.uk/conditions/Ovarian-cyst/'],
    'ectopic' => ['NHS guide to ectopic pregnancy', 'https://www.nhs.uk/conditions/Ectopic-pregnancy/'],
    'unexplained' => ['ASRM guidance on unexplained infertility', 'https://www.asrm.org/practice-guidance/practice-committee-documents/evidence-based-treatments-for-couples-with-unexplained-infertility-a-guideline-2020/'],
    'hatching' => ['HFEA patient guide to assisted hatching', 'https://www.hfea.gov.uk/treatments/treatment-add-ons/assisted-hatching/'],
    'blastocyst' => ['ASRM guidance on blastocyst culture', 'https://www.asrm.org/practice-guidance/practice-committee-documents/blastocyst-culture-and-transfer-in-clinically-assisted-reproduction-a-committee-opinion-20182/'],
];

$library = [
    'treatments' => [
        'ivf' => ['In Vitro Fertilisation (IVF)', 'Learn what an IVF cycle involves and what to discuss before choosing a plan.', [
            'How IVF works' => 'Eggs and sperm are brought together in a laboratory. If embryos develop, the clinic and patient discuss transfer and, where appropriate, freezing for future use.',
            'What to ask at your visit' => 'Ask which investigations you need, what the monitoring schedule may look like, and what could change your plan during the cycle.',
        ], 'ivf'],
        'iui' => ['Intrauterine Insemination (IUI)', 'A guide to the procedure and the decisions that come before it.', [
            'What happens during IUI?' => 'A clinician places a prepared sperm sample into the uterus around ovulation. The timing and the monitoring plan depend on your circumstances.',
            'Questions for your specialist' => 'Ask whether any tests are needed, how the appointment will be timed and what you would review together if the first attempt is unsuccessful.',
        ], 'iui'],
        'icsi' => ['Intracytoplasmic Sperm Injection (ICSI)', 'Understand how ICSI fits into an IVF cycle.', [
            'How ICSI differs within IVF' => 'With ICSI, an embryologist injects one sperm into an egg to assist fertilisation. This may be discussed when sperm quality or prior fertilisation is a concern.',
            'What to discuss' => 'Ask why ICSI is being considered in your case, what its limitations are and how the clinic will share fertilisation results with you.',
        ], 'icsi'],
        'freezing' => ['Egg & Embryo Freezing', 'Prepare for a fertility preservation consultation.', [
            'Two options to discuss' => 'Egg freezing stores unfertilised eggs. Embryo freezing stores embryos created with eggs and sperm during IVF. Ask how each option aligns with your circumstances and plans.',
            'Planning ahead' => 'Bring your questions about timing, storage arrangements, consent and ongoing costs. Ask what to expect when you are ready to discuss using stored eggs or embryos.',
        ], 'age'],
        'male-fertility' => ['Male Fertility Care', 'Start with an assessment and a conversation about the next steps.', [
            'Preparing for an evaluation' => 'Bring any previous semen analysis reports and a list of current medicines. The specialist may ask about health history and earlier treatment.',
            'Planning together' => 'A fertility evaluation can consider both partners in parallel. Ask when a repeat analysis or a referral might be appropriate and what each result could change.',
        ], 'evaluation'],
        'ultrasound' => ['Obstetric Ultrasound', 'Find out what to bring and who will review your scan.', [
            'Why a scan might be arranged' => 'Pregnancy scans may check dates, growth or other findings depending on why the clinician requested the scan and how far along the pregnancy is.',
            'Booking a recommended scan' => 'Call the centre with your referral. Ask about availability, preparation and when you will receive the report. Bring previous scan reports if you have them.',
        ], 'ultrasound'],
        'assisted-hatching' => ['Laser-Assisted Hatching', 'An educational guide to an optional IVF add-on.', [
            'What the term means' => 'Assisted hatching involves making an opening in the outer layer of an embryo. A laser is one method used to do this.',
            'Why the evidence matters' => 'Research has not established a benefit for routine use. Ask how the evidence applies to you, what the risks or costs are and whether the clinic offers it.',
        ], 'hatching'],
        'blastocyst-transfer' => ['Blastocyst Culture & Transfer', 'Understand a term that may come up during IVF planning.', [
            'What a blastocyst is' => 'A blastocyst is a later stage of early embryo development. Some IVF plans include growing embryos to this stage before a possible transfer or freezing.',
            'How timing is discussed' => 'Ask how the clinic decides on a transfer day, what will happen if embryos develop at different rates and how the team will update you.',
        ], 'blastocyst'],
    ],
    'conditions' => [
        'pcos' => ['PCOS & Fertility', 'Understand why irregular ovulation may come up in a fertility assessment.', [
            'How PCOS can affect ovulation' => 'Polycystic ovary syndrome can affect how often ovulation occurs. Period changes can have several causes, so your history and test results need to be considered together.',
            'What to bring' => 'Bring a record of recent cycles, any scan or blood test reports, and a list of medicines. Ask which findings matter for your fertility plans.',
        ], 'pcos'],
        'blocked-fallopian-tubes' => ['Blocked Fallopian Tubes', 'Learn how a specialist may review concerns about the fallopian tubes.', [
            'Why the tubes are assessed' => 'The fallopian tubes are a route for eggs and sperm to meet. A blockage can affect the chance of conception, and its location and whether one or both tubes are affected matter.',
            'Reviewing a test result' => 'Bring the tube test report and images if available. Ask how certain the finding is, whether more assessment is appropriate and which options the specialist would discuss.',
        ], 'evaluation'],
        'endometriosis' => ['Endometriosis & Fertility', 'Prepare to discuss pelvic symptoms and fertility goals together.', [
            'What endometriosis means' => 'Endometriosis involves tissue similar to the lining of the uterus growing elsewhere. It can cause pain and can be associated with fertility difficulties.',
            'What to discuss' => 'Bring previous imaging, surgery reports and a record of symptoms if you have them. Ask how any plan would balance symptom management and your family goals.',
        ], 'endometriosis'],
        'ovarian-cysts' => ['Ovarian Cysts', 'Understand what to ask when a scan identifies a cyst.', [
            'What a report may show' => 'An ovarian cyst is a fluid-filled sac in or on an ovary. Cysts differ by type and size, and many resolve without treatment.',
            'Questions for your clinician' => 'Ask what type of cyst is suspected, whether follow-up is needed, and how it could affect the timing of your fertility assessment.',
        ], 'cysts'],
        'ectopic-pregnancy' => ['Ectopic Pregnancy', 'A pregnancy growing outside the uterus needs prompt medical assessment.', [
            'When to seek care' => 'If you may be pregnant and have one-sided lower abdominal pain or unusual bleeding, seek urgent medical advice. Sudden severe pain, fainting or marked dizziness need immediate emergency care.',
            'After urgent care' => 'A clinician can explain what follow-up you need and what to discuss before trying for another pregnancy. Keep copies of your reports for that conversation.',
        ], 'ectopic'],
        'unexplained-infertility' => ['Unexplained Infertility', 'Understand what it means when initial tests do not find a clear cause.', [
            'What the term describes' => 'A specialist may use this term when the initial assessment has not identified a reason for difficulty conceiving. Ask which investigations have been completed and what they can show.',
            'Choosing next steps' => 'The discussion can take account of age, time spent trying, previous treatments and preferences. Ask what the benefits, uncertainties and costs are for each option.',
        ], 'unexplained'],
        'hormonal-imbalance' => ['Hormonal Imbalance', 'Understand how reproductive and thyroid hormones can affect ovulation and fertility.', [
            'Why hormone balance matters' => 'Hormones such as FSH, LH, prolactin, thyroid hormones and progesterone coordinate egg development, ovulation and the uterine lining. Even subtle shifts can affect cycle regularity.',
            'What to bring to your consultation' => 'Bring any recent blood test reports, thyroid profiles and a note of any medicines or supplements you take. Your specialist can explain which tests are relevant.',
        ], 'evaluation'],
        'ovulation-disorders' => ['Ovulation Disorders', 'Learn why an egg may not be released regularly and how ovulation is assessed.', [
            'How ovulation is evaluated' => 'Irregular or absent ovulation is a common factor in fertility consultations. A specialist may review cycle history alongside blood tests and ultrasound monitoring.',
            'Questions for your specialist' => 'Ask what may be affecting ovulation in your case, whether lifestyle or medical steps are appropriate, and how treatment response is monitored.',
        ], 'evaluation'],
        'irregular-menstrual-cycles' => ['Irregular Menstrual Cycles', 'Find out what cycle length changes can signal and what records help your doctor.', [
            'What counts as an irregular cycle' => 'Cycles that vary widely in length, are unusually short or long, or skip months can make timing conception difficult and may point to an underlying ovulation or hormone pattern.',
            'Preparing your cycle history' => 'Note the start dates and duration of your last three to six periods, along with any pain or heavy bleeding, to discuss at your visit.',
        ], 'pcos'],
        'low-ovarian-reserve' => ['Low Ovarian Reserve (Poor Egg Count)', 'Understand AMH, antral follicle counts and how ovarian reserve is discussed.', [
            'What ovarian reserve tests show' => 'Tests such as AMH (anti-Müllerian hormone) and ultrasound antral follicle counts estimate egg quantity, not necessarily egg quality or the chance of conceiving naturally.',
            'Planning your next steps' => 'Ask your specialist how your age, test results and personal goals fit together, and what options or timelines are worth considering.',
        ], 'age'],
        'premature-ovarian-insufficiency' => ['Premature Ovarian Insufficiency (POI)', 'A plain-language guide to early changes in ovarian function before age 40.', [
            'Understanding POI' => 'Premature ovarian insufficiency occurs when the ovaries stop functioning as expected before age 40, leading to irregular or absent periods and lower oestrogen levels.',
            'What to discuss at your visit' => 'Bring previous hormone and ultrasound reports. Ask about both long-term health support and the fertility pathways your specialist can talk through with you.',
        ], 'age'],
        'uterine-fibroids' => ['Uterine Fibroids', 'Learn when fibroids matter for fertility and how their size and position are reviewed.', [
            'How fibroids can affect conception' => 'Fibroids are benign growths in or around the uterus. Many do not affect fertility, while fibroids that distort the uterine cavity may be reviewed more closely.',
            'Questions to ask about your scan' => 'Ask where the fibroid is located, whether it affects the uterine lining, and whether monitoring alone or treatment is recommended before trying to conceive.',
        ], 'evaluation'],
        'uterine-abnormalities' => ['Uterine Abnormalities (Septum, Shape Issues)', 'Understand congenital uterine shape differences such as a uterine septum.', [
            'How uterine shape is assessed' => 'Differences in the shape of the uterus, such as a septum or bicornuate shape, are often identified during ultrasound or specialised imaging.',
            'Discussing options with your specialist' => 'Ask how the specific shape difference relates to conception or pregnancy care, and whether any further imaging or procedure would be helpful.',
        ], 'evaluation'],
        'thin-endometrium' => ['Thin Endometrium (Lining Issues)', 'Learn about the uterine lining’s role in implantation and how it is monitored.', [
            'Why the uterine lining is checked' => 'The endometrium is the inner lining of the uterus where an embryo implants. Clinicians measure its thickness and appearance on ultrasound during cycle monitoring.',
            'What to ask during monitoring' => 'Ask what lining measurements were seen on your scans, what factors can influence lining thickness, and how your protocol can be tailored.',
        ], 'ivf'],
        'endometrial-polyps' => ['Endometrial Polyps', 'Understand small growths in the uterine lining and when a specialist may review them.', [
            'What endometrial polyps are' => 'Endometrial polyps are small, usually non-cancerous growths attached to the inner lining of the uterus. They can sometimes cause irregular spotting or affect implantation.',
            'Questions for your consultation' => 'Ask whether a polyp was seen on ultrasound, whether a closer assessment such as hysteroscopy is advised, and how it fits into your fertility timeline.',
        ], 'evaluation'],
        'pelvic-inflammatory-disease' => ['Pelvic Inflammatory Disease (PID)', 'Learn how past pelvic infections can affect the fallopian tubes and fertility.', [
            'Why past infections matter' => 'Pelvic inflammatory disease is an infection of the reproductive organs that can sometimes leave scar tissue or affect the fallopian tubes if not treated early.',
            'What to share with your doctor' => 'Let your specialist know about any history of pelvic pain, infections or surgeries so they can recommend appropriate tube or pelvic assessments.',
        ], 'evaluation'],
        'recurrent-miscarriage' => ['Recurrent Miscarriage', 'Compassionate guidance on what tests and support to discuss after repeated pregnancy loss.', [
            'Looking for possible factors' => 'After repeated pregnancy losses, a specialist may review genetic, uterine, hormonal and clotting factors alongside both partners’ health histories.',
            'Preparing for a specialist review' => 'Bring any previous scan reports, pathology summaries and blood test results. Ask which investigations are recommended and what support is available in a future pregnancy.',
        ], 'evaluation'],
        'cervical-factors' => ['Cervical Factors (Cervical Mucus Issues)', 'Understand how cervical mucus and cervical health relate to conception and IUI.', [
            'The cervix’s role in conception' => 'Around ovulation, cervical mucus helps sperm travel into the uterus. Scarring from prior procedures or mucus changes can occasionally make this step harder.',
            'Options to discuss' => 'Tell your clinician about any previous cervical procedures. Ask whether a standard fertility evaluation or IUI is relevant to discuss in your situation.',
        ], 'iui'],
    ],
    'articles' => [
        'choosing-an-ivf-centre' => ['How to Choose an IVF Centre', 'Take a short list of practical questions to each clinic you are considering.', [
            'Ask who will look after you' => 'Find out who plans treatment, who explains results and who answers questions between visits. Ask which centre performs each part of the proposed care.',
            'Compare the details' => 'Ask for a written estimate, the clinic’s appointment schedule and an explanation of how it reports outcomes. Check how follow-up and urgent clinical questions are handled.',
        ], null],
        'fertility-treatment-costs' => ['Questions to Ask About Fertility Treatment Costs', 'Make it easier to compare estimates and plan your visits.', [
            'Ask for an itemised estimate' => 'Check whether the quote includes consultations, tests, medicines, follow-up and any related storage fees. Ask for the estimate in writing before paying.',
            'Plan for changes' => 'Ask what happens to your bill if a cycle is postponed or modified. For a Jeevan Pluro estimate, call reception and explain which consultation or service you are arranging.',
        ], null],
        'eating-well-before-pregnancy' => ['Eating Well While Trying to Conceive', 'Discuss your everyday diet and supplement questions at a preconception visit.', [
            'Start with your usual meals' => 'A balanced diet supports general health before pregnancy. Tell your clinician about dietary restrictions or concerns that affect what you eat.',
            'Bring a list of supplements' => 'Take the names and doses of supplements and regular medicines to your visit. Ask which ones are appropriate when planning a pregnancy.',
        ], 'preconception'],
        'third-trimester-appointments' => ['Planning Your Third-Trimester Appointments', 'Use this checklist to prepare for a visit with your maternity team.', [
            'Prepare your questions' => 'Bring your maternity records, recent reports and a list of concerns. Ask what each scheduled appointment will cover and when results will be available.',
            'Know whom to call' => 'Save your maternity team’s contact number. Ask who to contact between scheduled visits and how they want you to report a change in your baby’s usual movements.',
        ], 'antenatal'],
        'ivf-with-tubal-blockage' => ['IVF and Fallopian Tube Blockage', 'Prepare for a consultation when a test suggests a tube may be blocked.', [
            'Start with the findings' => 'Bring the original report and images. Ask your specialist what the test found, which tube is affected, and whether another assessment would change the plan.',
            'Understand the IVF discussion' => 'IVF brings eggs and sperm together in the laboratory. Ask why the specialist would or would not suggest IVF, and whether the tube finding changes the preparations needed.',
        ], 'evaluation'],
        'unexplained-infertility-hindi' => ['अनएक्सप्लेन्ड इन्फर्टिलिटी क्या है?', 'जब शुरुआती जाँचों से गर्भधारण में कठिनाई का स्पष्ट कारण पता नहीं चलता, तो डॉक्टर इस शब्द का इस्तेमाल कर सकते हैं।', [
            'पुरानी रिपोर्ट साथ रखें' => 'पहली मुलाक़ात में पिछली जाँचों, मासिक चक्र और किसी भी उपचार की जानकारी दें। पूछें कि अब तक कौन-सी जाँच हुई है और उसके नतीजों का क्या मतलब है।',
            'अगले कदम पर बात करें' => 'आपकी उम्र, गर्भधारण की कोशिश का समय और आपकी प्राथमिकताएँ चर्चा में शामिल हो सकती हैं। हर विकल्प की प्रक्रिया, खर्च और सीमाओं के बारे में पूछें।',
        ], 'unexplained'],
        'understanding-ivf-outcomes' => ['IVF के नतीजों को कैसे समझें?', 'परामर्श के दौरान क्लिनिक से पूछें कि वह किस नतीजे को मापता है और आपके लिए उसका क्या मतलब है।', [
            'आँकड़े किसके हैं?' => 'पूछें कि दिए गए आँकड़े आपकी उम्र और परिस्थितियों वाले मरीज़ों पर कितने लागू होते हैं। यह भी पूछें कि आँकड़े एक चक्र के हैं या कई चक्रों के।',
            'अपने विकल्प समझें' => 'विशेषज्ञ से पूछें कि आपके लिए किस योजना पर विचार किया जा रहा है और किन परिस्थितियों में वह योजना बदल सकती है।',
        ], 'ivf'],
        'understanding-baby-growth-scans' => ['Understanding Your Baby’s Growth Scan', 'Ask your maternity clinician to explain the measurements in context.', [
            'What a weight estimate means' => 'Ultrasound can estimate fetal weight. The care team interprets the measurement with gestational age, other findings and, when relevant, earlier scans.',
            'Questions to take home' => 'Ask what the report shows, whether you need another scan, and who will review results with you.',
        ], 'growth'],
        'age-and-ivf' => ['Age and IVF Planning', 'Talk about how age and your health history may affect the options available to you.', [
            'Discuss the timing of assessment' => 'Age is one factor in fertility planning. Bring information about previous tests, how long you have been trying, and any treatment you have already had.',
            'Ask about the applicable requirements' => 'If you are considering IVF, ask which eligibility requirements apply and which records the clinic needs. Request an explanation specific to your situation.',
        ], 'age'],
        'ivf-pregnancy-care' => ['Questions About Pregnancy Care After IVF', 'Plan who will oversee your care and which information you need to share.', [
            'Share relevant records' => 'Ask your fertility clinic for a treatment summary to give to your maternity team. Take earlier scan reports and a list of current medicines to your visit.',
            'Use an individual care plan' => 'Ask which follow-up visits and screening your maternity team recommends. Discuss any concerns about your individual pregnancy directly with the team looking after you.',
        ], 'antenatal'],
        'preparing-for-ivf' => ['Preparing for an IVF Consultation', 'Gather the records and questions that will make the first discussion more useful.', [
            'Put records in order' => 'Bring relevant scans, test results, details of previous cycles and a current medicines list. Write down which parts of an earlier plan you would like explained.',
            'Make time for practical questions' => 'Ask how often you may need to attend, how to reach your care team and what the clinic needs before a cycle can be scheduled.',
        ], 'ivf'],
        'early-pregnancy-symptoms' => ['Early Pregnancy Symptoms That Need Urgent Care', 'Know when to seek help if you might be pregnant.', [
            'When to ask for urgent assessment' => 'One-sided lower abdominal pain or unusual vaginal bleeding in a possible pregnancy needs urgent medical advice. Seek help even if you have not taken a pregnancy test.',
            'When it may be an emergency' => 'Seek immediate emergency care if you develop sudden severe abdominal pain, feel very dizzy or faint. A routine fertility appointment should not delay emergency care.',
        ], 'ectopic'],
    ],
];

return ['sources' => $sources, 'groups' => $library];
