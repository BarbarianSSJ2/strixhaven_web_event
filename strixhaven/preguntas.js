// preguntas.js
// Banco completo de 80 preguntas con bajo sesgo, basadas en psicología, filosofía y lore de Strixhaven.
const bancoPreguntas = [
    // Preguntas 1 - 20 (Originales)
    {
        pregunta: "Un sistema que usas todos los días colapsa por completo. ¿Qué es lo primero que haces?",
        respuestas: [
            { texto: "Busco a quién responsabilizar para que organice la reparación de inmediato.", valor: "Plumargéntea" },
            { texto: "Me adapto al momento e improviso una solución creativa sobre la marcha.", valor: "Prismari" },
            { texto: "Acepto que ya no servía y aprovecho la oportunidad para construir algo nuevo desde las bases.", valor: "Flosmarcitus" },
            { texto: "Reviso cómo se resolvieron colapsos similares en el pasado para no repetir errores.", valor: "Sapiéntium" },
            { texto: "Analizo las variables que causaron la falla para entender el problema de raíz.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "¿Qué te produce mayor satisfacción al terminar un proyecto complejo?",
        respuestas: [
            { texto: "El reconocimiento y el impacto directo que mi trabajo tiene en los demás.", valor: "Plumargéntea" },
            { texto: "Sentir que dejé una parte de mi alma y mi verdadera esencia en el resultado.", valor: "Prismari" },
            { texto: "Ver cómo mi esfuerzo da frutos tangibles, sin importar si fue un proceso sucio o difícil.", valor: "Flosmarcitus" },
            { texto: "Saber que he creado algo que perdurará y será útil para las futuras generaciones.", valor: "Sapiéntium" },
            { texto: "La elegancia de que todas las piezas hayan encajado perfectamente sin fallas lógicas.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Estás en un debate acalorado y sabes que tienes la razón. ¿Cómo convences al otro?",
        respuestas: [
            { texto: "Uso sus propias palabras en su contra hasta acorralarlo lógicamente.", valor: "Plumargéntea" },
            { texto: "Elevo la intensidad y le transmito mi pasión hasta que logre sentir lo que yo siento.", valor: "Prismari" },
            { texto: "Lo dejo hablar; la realidad y las consecuencias naturales le darán la lección eventualmente.", valor: "Flosmarcitus" },
            { texto: "Cito precedentes y hechos irrefutables que respaldan mi postura.", valor: "Sapiéntium" },
            { texto: "Desmonto su argumento mostrándole las inconsistencias estructurales de su pensamiento.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Llegas a una ciudad completamente nueva y desconocida. ¿Qué te llama más la atención?",
        respuestas: [
            { texto: "La jerarquía social y quiénes son las personas que realmente toman las decisiones allí.", valor: "Plumargéntea" },
            { texto: "La energía, la estética, la música y cómo se expresa la gente en las calles.", valor: "Prismari" },
            { texto: "Cómo la ciudad coexiste (o choca) con el entorno natural que la rodea.", valor: "Flosmarcitus" },
            { texto: "Los monumentos antiguos y las historias que cuentan sus edificios más viejos.", valor: "Sapiéntium" },
            { texto: "La eficiencia de su trazado urbano y cómo fluye la red de transporte.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Tienes que armar un equipo para una competencia importante. ¿A quién eliges?",
        respuestas: [
            { texto: "A los más ambiciosos y competitivos; la voluntad de ganar lo es todo.", valor: "Plumargéntea" },
            { texto: "A personas inspiradoras y apasionadas, aunque a veces sean impredecibles.", valor: "Prismari" },
            { texto: "A individuos resilientes que no se rindan ante el trabajo pesado o desagradable.", valor: "Flosmarcitus" },
            { texto: "A gente con mucha experiencia previa que conozca los métodos que ya están probados.", valor: "Sapiéntium" },
            { texto: "A perfiles altamente especializados que complementen exactamente las áreas que nos faltan.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Acabas de cometer un error que costará caro. ¿Cómo lo procesas?",
        respuestas: [
            { texto: "Controlo los daños en mi reputación y busco la forma de convertirlo en una ventaja.", valor: "Plumargéntea" },
            { texto: "Me frustra profundamente, pero uso esa intensidad para motivarme a no rendirme.", valor: "Prismari" },
            { texto: "Lo acepto rápido. El fracaso es solo abono necesario para el crecimiento futuro.", valor: "Flosmarcitus" },
            { texto: "Repaso todo lo que hice paso a paso para documentar el fallo y evitarlo a toda costa.", valor: "Sapiéntium" },
            { texto: "Ajusto mis cálculos. Claramente omití una variable importante en mi modelo mental.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Si pudieras dejar un solo objeto en una cápsula del tiempo, ¿qué sería?",
        respuestas: [
            { texto: "Un manifiesto con mis ideales para influir en los líderes del mañana.", valor: "Plumargéntea" },
            { texto: "Mi obra más personal, aquella que captura exactamente quién fui.", valor: "Prismari" },
            { texto: "Una semilla resistente o muestra capaz de germinar en cualquier época.", valor: "Flosmarcitus" },
            { texto: "Una reliquia familiar junto con la historia detallada de su linaje.", valor: "Sapiéntium" },
            { texto: "Un disco con la recopilación del conocimiento científico más puro de esta era.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Frente a un fenómeno inexplicable, tu primer instinto es:",
        respuestas: [
            { texto: "Preguntarme cómo puedo utilizarlo a mi favor o sacar ventaja de la situación.", valor: "Plumargéntea" },
            { texto: "Maravillarme ante su belleza o su poder bruto sin intentar contenerlo.", valor: "Prismari" },
            { texto: "Observar cómo afecta a su entorno inmediato y si altera el ciclo normal de las cosas.", valor: "Flosmarcitus" },
            { texto: "Buscar paralelos en textos para ver si alguien más ya lo había presenciado.", valor: "Sapiéntium" },
            { texto: "Medirlo, aislarlo y tratar de deducir la ley subyacente que lo rige.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Si te nombran líder de un proyecto, tu estilo se define por:",
        respuestas: [
            { texto: "Dar directrices claras, motivar y exigir excelencia absoluta de todos.", valor: "Plumargéntea" },
            { texto: "Inspirar con el ejemplo y dejar que la creatividad fluya sin tantas ataduras.", valor: "Prismari" },
            { texto: "Asegurarme de que el grupo tenga lo necesario para sobrevivir, adaptándonos en el camino.", valor: "Flosmarcitus" },
            { texto: "Apoyarme en la sabiduría colectiva y respetar las tradiciones que ya funcionan.", valor: "Sapiéntium" },
            { texto: "Organizar a cada miembro como un engranaje en una máquina perfectamente calibrada.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Lo que más te paralizaría en la vida sería:",
        respuestas: [
            { texto: "Perder mi voz, mi capacidad de influencia y volverme irrelevante.", valor: "Plumargéntea" },
            { texto: "Quedarme sin inspiración o sentir que mi vida es gris y monótona.", valor: "Prismari" },
            { texto: "La esterilidad; no poder crecer ni dejar que algo nuevo florezca.", valor: "Flosmarcitus" },
            { texto: "El olvido; que todo lo que me importa desaparezca sin dejar rastro.", valor: "Sapiéntium" },
            { texto: "La irracionalidad; vivir en un entorno donde las reglas cambian sin ningún sentido.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "¿Qué cualidad admiras más en un mentor o maestro?",
        respuestas: [
            { texto: "Su carisma y su asombrosa capacidad de conseguir lo que quiere con solo hablar.", valor: "Plumargéntea" },
            { texto: "Su pasión arrolladora y la capacidad de pensar y actuar fuera de la caja.", valor: "Prismari" },
            { texto: "Su realismo crudo y su capacidad de aprovechar hasta el último recurso disponible.", valor: "Flosmarcitus" },
            { texto: "Su inmenso conocimiento acumulado y el profundo respeto por sus antecesores.", valor: "Sapiéntium" },
            { texto: "Su objetividad impecable y su brillantez lógica y analítica.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Te encuentras un muro gigante e infranqueable en tu camino. ¿Qué haces?",
        respuestas: [
            { texto: "Convenzo a alguien más fuerte para que lo derribe por mí o me ayude a cruzar.", valor: "Plumargéntea" },
            { texto: "Gasto todas mis energías intentando volarlo en mil pedazos de manera espectacular.", valor: "Prismari" },
            { texto: "Busco fisuras donde la humedad o las raíces estén debilitando la piedra pacientemente.", valor: "Flosmarcitus" },
            { texto: "Estudio la arquitectura del muro para encontrar el mecanismo oculto o la puerta secreta.", valor: "Sapiéntium" },
            { texto: "Calculo la altura y la trayectoria exacta necesaria para construir una rampa perfecta.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Te informan que todas las reglas de tu entorno acaban de cambiar radicalmente.",
        respuestas: [
            { texto: "Busco inmediatamente los vacíos legales en las nuevas reglas para tomar la delantera.", valor: "Plumargéntea" },
            { texto: "Protesto si limitan mi libertad, pero lo veo como un reto para romper el molde.", valor: "Prismari" },
            { texto: "Me adapto sin quejarme; la supervivencia pertenece al que se amolda al nuevo ecosistema.", valor: "Flosmarcitus" },
            { texto: "Comparo las nuevas reglas con las antiguas para ver qué principios valiosos se perdieron.", valor: "Sapiéntium" },
            { texto: "Analizo el nuevo sistema para encontrar la forma más eficiente de optimizar mi esfuerzo.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Un amigo viene a ti con un dilema personal muy grave. ¿Qué le ofreces?",
        respuestas: [
            { texto: "Las palabras exactas que necesita escuchar para empoderarse y tomar acción.", valor: "Plumargéntea" },
            { texto: "Mi empatía total; lloro o me enojo con él para que sepa que no está solo.", valor: "Prismari" },
            { texto: "Una perspectiva realista: algunas cosas duelen y solo queda seguir adelante.", valor: "Flosmarcitus" },
            { texto: "Un consejo basado en una experiencia similar que viví yo o alguien más en el pasado.", valor: "Sapiéntium" },
            { texto: "Un análisis objetivo de sus opciones, listando los pros y los contras de cada camino.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Tienes un presupuesto muy limitado para resolver un problema importante.",
        respuestas: [
            { texto: "Hago alianzas y negocio con otras personas para que pongan lo que me falta.", valor: "Plumargéntea" },
            { texto: "Invierto todo en una sola jugada arriesgada pero brillante. Todo o nada.", valor: "Prismari" },
            { texto: "Reutilizo materiales que otros consideran basura. Todo tiene un segundo uso.", valor: "Flosmarcitus" },
            { texto: "Busco en los archivos si hay alguna herramienta antigua olvidada que sirva gratis.", valor: "Sapiéntium" },
            { texto: "Distribuyo el presupuesto milimétricamente usando una planificación estricta.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "¿Qué crees que dirige realmente el destino del mundo?",
        respuestas: [
            { texto: "Las historias que nos contamos y las personas que saben cómo contarlas.", valor: "Plumargéntea" },
            { texto: "Las pasiones incontrolables y los destellos de genialidad espontánea.", valor: "Prismari" },
            { texto: "La marcha constante de la naturaleza, el nacimiento y la inevitable decadencia.", valor: "Flosmarcitus" },
            { texto: "Las decisiones que tomamos en el pasado y cómo resuenan en el presente.", valor: "Sapiéntium" },
            { texto: "Leyes fundamentales y patrones que pueden ser descifrados con tiempo y estudio.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Vas a una galería de arte. ¿Frente a qué tipo de obra te quedas más tiempo?",
        respuestas: [
            { texto: "Una obra provocativa que reta a la sociedad y hace que la gente discuta.", valor: "Plumargéntea" },
            { texto: "Una pintura abstracta, llena de colores vibrantes y energía desbordante.", valor: "Prismari" },
            { texto: "Una fotografía hiperrealista de la naturaleza, cruda y sin filtros.", valor: "Flosmarcitus" },
            { texto: "Un tapiz o escultura milenaria que muestra cómo vivía una cultura desaparecida.", valor: "Sapiéntium" },
            { texto: "Una pieza de arte cinético o geométrico impulsada por mecanismos precisos.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Quedan 5 minutos para entregar algo crucial y no está terminado.",
        respuestas: [
            { texto: "Presento lo que hay con tanta confianza que nadie nota que está incompleto.", valor: "Plumargéntea" },
            { texto: "Entro en un frenesí creativo e improviso un cierre espectacular pero caótico.", valor: "Prismari" },
            { texto: "Corto las partes que no sirven y entrego un esqueleto funcional y minimalista.", valor: "Flosmarcitus" },
            { texto: "Agrego notas citando por qué el proceso requiere más tiempo basándome en estándares.", valor: "Sapiéntium" },
            { texto: "Estimo el tiempo real que falta e informo objetivamente de la demora exacta.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Te ofrecen un don mágico extraordinario. ¿Cuál eliges?",
        respuestas: [
            { texto: "El poder de saber exactamente qué decir para convencer a cualquier persona.", valor: "Plumargéntea" },
            { texto: "La capacidad de manifestar mis emociones en fenómenos físicos a mi alrededor.", valor: "Prismari" },
            { texto: "Un instinto perfecto para saber qué cosas deben prosperar y cuáles deben perecer.", valor: "Flosmarcitus" },
            { texto: "La habilidad de tocar cualquier objeto y ver toda su historia y a sus dueños anteriores.", valor: "Sapiéntium" },
            { texto: "Una mente capaz de ver las probabilidades de todas las posibilidades futuras.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "¿Qué actividad prefieres en tu tiempo libre absoluto?",
        respuestas: [
            { texto: "Leer algo persuasivo, liderar un grupo o afilar mis habilidades sociales.", valor: "Plumargéntea" },
            { texto: "Crear, pintar, tocar un instrumento o dejarme llevar por la inspiración del momento.", valor: "Prismari" },
            { texto: "Estar en contacto con la tierra, caminar sin rumbo o simplemente observar el entorno.", valor: "Flosmarcitus" },
            { texto: "Coleccionar objetos extraños, visitar museos o leer biografías fascinantes.", valor: "Sapiéntium" },
            { texto: "Resolver rompecabezas complejos, sudokus o juegos de estrategia pura.", valor: "Quandrix" }
        ]
    },
    
    // Preguntas 21 - 50 (Las que ya tenías)
    {
        pregunta: "Alguien te cuenta un secreto que podría cambiar la vida de varias personas. ¿Qué haces?",
        respuestas: [
            { texto: "Lo guardo, pero pienso en cómo esa información podría serme útil en una futura negociación.", valor: "Plumargéntea" },
            { texto: "Siento el peso emocional de inmediato y probablemente reaccione visceralmente ante quien me lo cuenta.", valor: "Prismari" },
            { texto: "Evalúo a quién lastima menos si se sabe o se oculta, buscando el menor daño colateral.", valor: "Flosmarcitus" },
            { texto: "Reflexiono sobre el origen de ese secreto y las razones pasadas que lo mantuvieron oculto.", valor: "Sapiéntium" },
            { texto: "Analizo la veracidad de la información y calculo las probabilidades de que se haga público de todas formas.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "En una discusión grupal, ¿cuál suele ser tu papel?",
        respuestas: [
            { texto: "Aquel que termina dirigiendo la conversación y llevando a los demás a su punto de vista.", valor: "Plumargéntea" },
            { texto: "El que inyecta la energía, defendiendo las posturas con mayor fervor y convicción.", valor: "Prismari" },
            { texto: "El que aterriza a los demás a la realidad cruda cuando se pierden en idealismos.", valor: "Flosmarcitus" },
            { texto: "El que recuerda experiencias o acuerdos previos para evitar que se discuta en círculos.", valor: "Sapiéntium" },
            { texto: "El que detecta las contradicciones en los argumentos de los demás y busca el esquema más eficiente.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Descubres que alguien en quien confiabas te ha mentido. Tu primera reacción es:",
        respuestas: [
            { texto: "Sonreír por fuera, pero planear cuidadosamente cómo quitarle su poder o influencia.", valor: "Plumargéntea" },
            { texto: "Explotar emocionalmente y confrontar a la persona para que sienta mi decepción.", valor: "Prismari" },
            { texto: "Cortar la relación de raíz. Lo que está podrido debe podarse para que lo demás crezca.", valor: "Flosmarcitus" },
            { texto: "Indagar en su historia personal para entender el trauma o motivo que lo llevó a mentir.", valor: "Sapiéntium" },
            { texto: "Revaluar todos mis tratos con esa persona, ajustando mis parámetros de confianza a cero.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Tienes que elegir un regalo significativo para alguien importante. ¿Qué buscas?",
        respuestas: [
            { texto: "Algo de estatus, elegante o que deje claro lo mucho que lo valoro (y me valoro).", valor: "Plumargéntea" },
            { texto: "Algo hecho por mí, o una experiencia intensa que le provoque una lágrima de emoción.", valor: "Prismari" },
            { texto: "Algo útil, resistente y que mejore con el tiempo o le sirva para su supervivencia diaria.", valor: "Flosmarcitus" },
            { texto: "Un objeto antiguo o una primera edición de un libro con un significado profundo detrás.", valor: "Sapiéntium" },
            { texto: "Algo ingenioso, un rompecabezas complejo o una herramienta de alta precisión funcional.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "¿Cómo sueles organizar tu espacio de trabajo o habitación?",
        respuestas: [
            { texto: "Impecable, proyectando una imagen de éxito absoluto a quien lo vea.", valor: "Plumargéntea" },
            { texto: "Un desorden organizado lleno de estímulos visuales, notas y recuerdos inspiradores.", valor: "Prismari" },
            { texto: "No me importa la estética, solo tengo a la mano lo que es estrictamente necesario para funcionar.", valor: "Flosmarcitus" },
            { texto: "Lleno de libros, archivos, colecciones y objetos ordenados por su cronología o significado.", valor: "Sapiéntium" },
            { texto: "Optimizado. Todo está colocado a la distancia perfecta según la frecuencia con la que lo uso.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Si tuvieras que escribir un libro, ¿de qué trataría?",
        respuestas: [
            { texto: "Una guía sobre persuasión, poder y cómo alcanzar la cima en cualquier disciplina.", valor: "Plumargéntea" },
            { texto: "Una novela intensa y dramática sobre pasiones, amor y rebeldía desenfrenada.", valor: "Prismari" },
            { texto: "Un diario de supervivencia enfrentando las condiciones más adversas del mundo natural.", valor: "Flosmarcitus" },
            { texto: "Una investigación biográfica sobre una civilización olvidada y sus secretos de éxito.", valor: "Sapiéntium" },
            { texto: "Un tratado sobre la relación intrínseca entre las matemáticas y la música del universo.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "¿Qué te causa mayor ansiedad en un entorno social?",
        respuestas: [
            { texto: "Sentir que no tengo el control de la narrativa o que estoy siendo opacado.", valor: "Plumargéntea" },
            { texto: "Tener que reprimir mi verdadera personalidad para encajar en un grupo aburrido.", valor: "Prismari" },
            { texto: "La falsedad y las cortesías vacías; preferiría estar solo que fingir que me importan.", valor: "Flosmarcitus" },
            { texto: "No tener un tema de conversación profundo o estar rodeado de gente sin cultura.", valor: "Sapiéntium" },
            { texto: "El caos impredecible de las interacciones humanas cuando no siguen una lógica clara.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "En tu opinión, el mayor signo de debilidad es:",
        respuestas: [
            { texto: "La falta de ambición y dejarse pisotear por otros sin luchar.", valor: "Plumargéntea" },
            { texto: "La apatía. No sentir nada o ser incapaz de asombrarse ante el mundo.", valor: "Prismari" },
            { texto: "El sentimentalismo inútil que te impide tomar decisiones difíciles pero necesarias.", valor: "Flosmarcitus" },
            { texto: "La ignorancia voluntaria; negarse a aprender de los errores de quienes vivieron antes.", valor: "Sapiéntium" },
            { texto: "Tomar decisiones basadas únicamente en corazonadas, ignorando los datos evidentes.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Encuentras una llave extraña y antigua sin cerradura aparente. ¿Qué piensas?",
        respuestas: [
            { texto: "Me pregunto a quién perteneció y qué ventaja me daría abrir su respectiva puerta.", valor: "Plumargéntea" },
            { texto: "Me fascina su diseño y la imagino como el inicio de una aventura inesperada y emocionante.", valor: "Prismari" },
            { texto: "Si no me sirve de nada pronto, la descarto o la fundo para aprovechar el material.", valor: "Flosmarcitus" },
            { texto: "Examino sus inscripciones e intento rastrear su origen histórico en algún catálogo.", valor: "Sapiéntium" },
            { texto: "Mido sus dientes y proporciones para deducir mecánicamente el tipo de cerradura que abre.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "El fin justifica los medios...",
        respuestas: [
            { texto: "Completamente. Quien no está dispuesto a hacer lo necesario, no merece el resultado.", valor: "Plumargéntea" },
            { texto: "Solo si el fin es crear algo verdaderamente grandioso, hermoso y que cambie paradigmas.", valor: "Prismari" },
            { texto: "Sí, es el orden natural. El depredador no se disculpa con la presa para sobrevivir.", valor: "Flosmarcitus" },
            { texto: "No. Los medios equivocados destruyen nuestro legado y manchan la historia que dejamos.", valor: "Sapiéntium" },
            { texto: "Depende estrictamente de un análisis del costo-beneficio a largo plazo.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "¿Cómo te enfrentas a una regla que consideras injusta?",
        respuestas: [
            { texto: "La obedezco en público, pero en privado encuentro la forma de usarla contra quien la creó.", valor: "Plumargéntea" },
            { texto: "Me rebelo abiertamente y animo a otros a destruirla mediante una protesta sonora.", valor: "Prismari" },
            { texto: "La ignoro de forma discreta si me estorba, siguiendo mis propios instintos de supervivencia.", valor: "Flosmarcitus" },
            { texto: "Presento un precedente histórico detallando por qué esa regla falló en el pasado.", valor: "Sapiéntium" },
            { texto: "Redacto un documento demostrando matemáticamente la ineficiencia de dicha regla.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Una persona te está contando una historia muy exagerada. Tú:",
        respuestas: [
            { texto: "Le sigo el juego para ganarme su confianza, sabiendo que puedo manipular esa vanidad.", valor: "Plumargéntea" },
            { texto: "Me dejo llevar por la narrativa y me emociono junto a ella, aunque sepa que exagera.", valor: "Prismari" },
            { texto: "Desconecto rápidamente. No tengo paciencia para florituras que no aportan valor real.", valor: "Flosmarcitus" },
            { texto: "Empiezo a hacerle preguntas muy específicas para ver si su relato tiene inconsistencias.", valor: "Sapiéntium" },
            { texto: "Identifico mentalmente los porcentajes de exageración calculando las probabilidades del evento.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "¿Qué significa el éxito para ti?",
        respuestas: [
            { texto: "Tener influencia absoluta, estatus y que mi nombre abra cualquier puerta.", valor: "Plumargéntea" },
            { texto: "Vivir libremente, expresándome sin censura y sintiendo cada emoción al máximo.", valor: "Prismari" },
            { texto: "Ser completamente autosuficiente y saber que puedo prosperar en cualquier circunstancia.", valor: "Flosmarcitus" },
            { texto: "Dejar un cuerpo de conocimiento o una obra que la humanidad atesore por siglos.", valor: "Sapiéntium" },
            { texto: "Entender cómo funciona el mundo en su nivel más profundo y descifrar sus enigmas.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Te dan la oportunidad de viajar a un lugar desconocido. ¿Cómo te preparas?",
        respuestas: [
            { texto: "Averiguo quiénes son las personas clave del lugar para empezar a tejer mi red de contactos.", valor: "Plumargéntea" },
            { texto: "No me preparo mucho, quiero sorprenderme y dejar que la intuición me guíe al llegar.", valor: "Prismari" },
            { texto: "Preparo suministros básicos de supervivencia y analizo los peligros del ecosistema.", valor: "Flosmarcitus" },
            { texto: "Leo todos los libros y guías posibles sobre la cultura y el pasado del destino.", valor: "Sapiéntium" },
            { texto: "Trazo mapas óptimos de las rutas, horarios y presupuesto en una hoja de cálculo.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Un proyecto tuyo es rechazado duramente por un supervisor. Tú:",
        respuestas: [
            { texto: "Asimilo la crítica y mejoro mi habilidad de vender mi idea para la próxima vez.", valor: "Plumargéntea" },
            { texto: "Me siento atacado personalmente, pero uso esa frustración para crear algo aún más atrevido.", valor: "Prismari" },
            { texto: "Tiro a la basura lo que no sirvió sin apego y reciclo las bases útiles para el siguiente intento.", valor: "Flosmarcitus" },
            { texto: "Exijo una retroalimentación fundamentada en criterios ya establecidos y clásicos.", valor: "Sapiéntium" },
            { texto: "Reviso si los parámetros de evaluación de mi supervisor tienen fallas lógicas antes de corregir.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "¿Qué prefieres que piensen los demás de ti?",
        respuestas: [
            { texto: "Que soy alguien a quien deben respetar y nunca subestimar.", valor: "Plumargéntea" },
            { texto: "Que soy inigualable, auténtico y profundamente original.", valor: "Prismari" },
            { texto: "Que soy de fiar en una crisis, pragmático y resistente a todo.", valor: "Flosmarcitus" },
            { texto: "Que soy sabio, profundo y una biblioteca andante de conocimiento.", valor: "Sapiéntium" },
            { texto: "Que soy brillante, objetivo y alguien que nunca falla en sus conclusiones.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "De las siguientes opciones, ¿cuál es tu entorno ideal para pensar?",
        respuestas: [
            { texto: "Un salón elegante o un club privado donde me sienta rodeado de la élite.", valor: "Plumargéntea" },
            { texto: "Un lugar ruidoso, lleno de colores o música, donde haya caos inspirador.", valor: "Prismari" },
            { texto: "En medio de la naturaleza agreste, lejos de la ciudad y lo artificial.", valor: "Flosmarcitus" },
            { texto: "Una biblioteca antigua, silenciosa y rodeada de viejos pergaminos o libros.", valor: "Sapiéntium" },
            { texto: "Un cuarto blanco, minimalista, sin ninguna distracción visual que altere mis cálculos.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Un familiar te regala un mueble antiguo, pero muy dañado. ¿Qué le haces?",
        respuestas: [
            { texto: "Lo restauro dándole un toque de lujo moderno para que impresione a mis invitados.", valor: "Plumargéntea" },
            { texto: "Lo pinto de colores llamativos y lo convierto en una pieza de arte conceptual.", valor: "Prismari" },
            { texto: "Si la madera está podrida lo desarmo; usaré lo poco que sirva para reparar otra cosa.", valor: "Flosmarcitus" },
            { texto: "Lo restauro meticulosamente usando las técnicas exactas de la época en que fue creado.", valor: "Sapiéntium" },
            { texto: "Analizo su estructura y decido si el balance estructural soporta una reparación eficiente.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "El universo está...",
        respuestas: [
            { texto: "...lleno de oportunidades para quienes tienen el coraje de tomarlas antes que los demás.", valor: "Plumargéntea" },
            { texto: "...vivo. Es un espectáculo constante de caos, belleza y emociones entrelazadas.", valor: "Prismari" },
            { texto: "...en constante equilibrio. Todo lo que nace debe morir para nutrir lo siguiente.", valor: "Flosmarcitus" },
            { texto: "...escrito en las estrellas y en las ruinas. Somos herederos de un pasado inmenso.", valor: "Sapiéntium" },
            { texto: "...codificado. Todo, absolutamente todo, obedece a un sistema de reglas matemáticas.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Si fueras el protagonista de un cuento tradicional, ¿qué tipo de personaje serías?",
        respuestas: [
            { texto: "El antihéroe carismático que logra engañar a los reyes para quedarse con el trono.", valor: "Plumargéntea" },
            { texto: "El bardo salvaje cuya canción tiene el poder de alterar los corazones y el clima.", valor: "Prismari" },
            { texto: "El ermitaño del bosque que entiende los venenos y remedios que nadie más comprende.", valor: "Flosmarcitus" },
            { texto: "El erudito viajero que descubre la profecía olvidada que salva al reino.", valor: "Sapiéntium" },
            { texto: "El mago astrónomo que, mediante cálculos precisos, predice la llegada del dragón.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Juegas un juego de mesa de estrategia. ¿Cuál es tu táctica principal?",
        respuestas: [
            { texto: "Hacer pactos secretos con otros jugadores y traicionarlos en el momento exacto.", valor: "Plumargéntea" },
            { texto: "Hacer jugadas impredecibles y llamativas que confundan por completo a mis rivales.", valor: "Prismari" },
            { texto: "Acumular recursos lentamente en una esquina hasta volverme invulnerable.", valor: "Flosmarcitus" },
            { texto: "Leer el manual tres veces y basarme en jugadas clásicas que han ganado torneos.", valor: "Sapiéntium" },
            { texto: "Calcular mentalmente las probabilidades de las tiradas de dados antes de cada movimiento.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Te encuentras con una situación donde dos de tus amigos se están peleando.",
        respuestas: [
            { texto: "Tomo el control de la conversación y decido yo mismo quién tiene la razón.", valor: "Plumargéntea" },
            { texto: "Trato de que ambos saquen todo lo que sienten para que la catarsis limpie el ambiente.", valor: "Prismari" },
            { texto: "Me aparto. Si la amistad no es lo suficientemente fuerte, es natural que muera.", valor: "Flosmarcitus" },
            { texto: "Les recuerdo los buenos momentos que han compartido en el pasado para calmarlos.", valor: "Sapiéntium" },
            { texto: "Escucho ambas versiones y señalo fríamente las falacias en los argumentos de cada uno.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "¿Cómo te enfrentas a un miedo profundo?",
        respuestas: [
            { texto: "Lo escondo bajo una fachada de extrema confianza; nadie puede verme vulnerable.", valor: "Plumargéntea" },
            { texto: "Lo abrazo, lo expreso y lo convierto en la inspiración para mi próxima creación.", valor: "Prismari" },
            { texto: "Lo acepto como un instinto biológico de supervivencia y sigo adelante a pesar de él.", valor: "Flosmarcitus" },
            { texto: "Busco cómo figuras históricas o mitológicas vencieron miedos similares en su tiempo.", valor: "Sapiéntium" },
            { texto: "Racionalizo el miedo, entendiendo que es solo una respuesta neurológica y estadística.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Te proponen un trato que parece demasiado bueno para ser verdad.",
        respuestas: [
            { texto: "Confío en mis habilidades de negociación para salir ganando, sin importar la trampa.", valor: "Plumargéntea" },
            { texto: "Si me emociona lo suficiente, salto al vacío sin pensarlo demasiado.", valor: "Prismari" },
            { texto: "Asumo inmediatamente que hay un precio oculto y me preparo para pagar las consecuencias.", valor: "Flosmarcitus" },
            { texto: "Investigo los antecedentes y la reputación pasada de quien me está haciendo la oferta.", valor: "Sapiéntium" },
            { texto: "Hago un desglose exhaustivo de las letras pequeñas buscando el fallo en la propuesta.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Tu animal favorito de los siguientes sería:",
        respuestas: [
            { texto: "Un cuervo o un zorro, inteligentes y escurridizos.", valor: "Plumargéntea" },
            { texto: "Un pavo real o un tigre, majestuosos, hermosos y salvajes.", valor: "Prismari" },
            { texto: "Un cocodrilo o un buitre, depredadores que mantienen el ciclo limpio y funcional.", valor: "Flosmarcitus" },
            { texto: "Un elefante o una tortuga centenaria, sabios y con memoria inquebrantable.", valor: "Sapiéntium" },
            { texto: "Una araña o un panal de abejas, constructores de geometría perfecta.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Si pudieras eliminar algo del mundo para siempre, ¿qué elegirías?",
        respuestas: [
            { texto: "La mediocridad de aquellos que no se atreven a buscar la grandeza.", valor: "Plumargéntea" },
            { texto: "El aburrimiento y la falta de pasión que vuelve gris a la gente.", valor: "Prismari" },
            { texto: "La negación ante la muerte y el miedo irracional a perder cosas materiales.", valor: "Flosmarcitus" },
            { texto: "La amnesia cultural; olvidar de dónde venimos y qué hemos superado.", valor: "Sapiéntium" },
            { texto: "Las supersticiones y la toma de decisiones sin un sustento empírico.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "¿Qué frase resonaría más contigo como lema de vida?",
        respuestas: [
            { texto: "El mundo pertenece a quienes saben usar las palabras correctas.", valor: "Plumargéntea" },
            { texto: "Quema rápido, brilla fuerte y no dejes indiferente a nadie.", valor: "Prismari" },
            { texto: "De lo que se marchita, brota siempre la semilla del mañana.", valor: "Flosmarcitus" },
            { texto: "En las cenizas de ayer está escrito el mapa hacia el futuro.", valor: "Sapiéntium" },
            { texto: "La verdad no se opina, la verdad se calcula.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Estás cocinando y te das cuenta de que te falta un ingrediente clave.",
        respuestas: [
            { texto: "Convenzo a un vecino de que me lo dé usando mi encanto.", valor: "Plumargéntea" },
            { texto: "Añado especias completamente diferentes y creo una receta extravagante y arriesgada.", valor: "Prismari" },
            { texto: "Uso las sobras de ayer y cualquier cosa que esté a punto de echarse a perder.", valor: "Flosmarcitus" },
            { texto: "Busco en un recetario antiguo si había una sustitución tradicional para esto.", valor: "Sapiéntium" },
            { texto: "Calculo la proporción química que falta e intento sustituirla por algo con el mismo PH.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "¿Cómo manejas una rutina monótona?",
        respuestas: [
            { texto: "Me encargo de automatizarla delegándosela a alguien más rápidamente.", valor: "Plumargéntea" },
            { texto: "La rompo de inmediato. No puedo soportar hacer lo mismo todos los días.", valor: "Prismari" },
            { texto: "La veo como el ciclo de las estaciones, inevitable y necesaria para la supervivencia.", valor: "Flosmarcitus" },
            { texto: "Encuentro confort en la tradición y en hacer las cosas como siempre se han hecho.", valor: "Sapiéntium" },
            { texto: "Busco maneras de optimizarla constantemente bajando mis tiempos a la perfección.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "En una exposición científica o mágica, ¿qué presentación te atrapa?",
        respuestas: [
            { texto: "La que argumenta mejor y destruye las teorías de sus competidores.", valor: "Plumargéntea" },
            { texto: "La que tiene explosiones, luces y un presentador sumamente carismático y ruidoso.", valor: "Prismari" },
            { texto: "La que muestra adaptaciones biológicas extrañas en ambientes tóxicos.", valor: "Flosmarcitus" },
            { texto: "La que revela el uso de un artefacto que llevaba siglos sin ser comprendido.", valor: "Sapiéntium" },
            { texto: "La que presenta un nuevo modelo teórico unificando dos leyes físicas aparentes.", valor: "Quandrix" }
        ]
    },

    // -----------------------------------------------------
    // Preguntas 51 - 80 (Nuevas Adiciones)
    // -----------------------------------------------------
    {
        pregunta: "En un jardín mágico abandonado, ¿qué es lo primero que haces?",
        respuestas: [
            { texto: "Busco una flor exótica que pueda vender o usar como soborno en la corte.", valor: "Plumargéntea" },
            { texto: "Me inspiro en su belleza salvaje para pintar un cuadro o componer una melodía.", valor: "Prismari" },
            { texto: "Recolecto hongos y musgo que crecen de la madera podrida para usarlos más tarde.", valor: "Flosmarcitus" },
            { texto: "Busco inscripciones ocultas en las estatuas rotas para saber quién construyó este lugar.", valor: "Sapiéntium" },
            { texto: "Analizo el patrón matemático de crecimiento de las hojas para calcular cuánto tiempo lleva abandonado.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "¿Qué tipo de desafío intelectual disfrutas más?",
        respuestas: [
            { texto: "Un juego de engaño social donde debo descubrir quién miente y manipular a los demás.", valor: "Plumargéntea" },
            { texto: "Un lienzo en blanco o un escenario donde yo mismo invento las reglas y el propósito.", valor: "Prismari" },
            { texto: "Un ecosistema cerrado donde debo gestionar los recursos limitados para que no colapse.", valor: "Flosmarcitus" },
            { texto: "Un texto encriptado en un idioma muerto que debo traducir palabra por palabra.", valor: "Sapiéntium" },
            { texto: "Un cubo rubik o una ecuación extremadamente compleja con una única solución perfecta.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Te encuentras atrapado en una tormenta terrible en medio de un viaje.",
        respuestas: [
            { texto: "Convenzo a alguien más precavido de que me comparta su refugio.", valor: "Plumargéntea" },
            { texto: "Salgo a sentir la lluvia y los truenos, dejando que la energía del clima me electrize.", valor: "Prismari" },
            { texto: "Me cubro con barro y hojas grandes; la tormenta es solo agua y nutrirá la tierra.", valor: "Flosmarcitus" },
            { texto: "Busco refugio en una cueva o ruina milenaria que haya soportado tormentas peores.", valor: "Sapiéntium" },
            { texto: "Calculo la trayectoria del viento y los rayos para posicionarme en el punto estadísticamente más seguro.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "¿Cómo defines la 'magia' o el 'poder' en su forma más pura?",
        respuestas: [
            { texto: "El control absoluto sobre las mentes y voluntades de quienes te rodean.", valor: "Plumargéntea" },
            { texto: "La expresión incontrolable del alma convertida en energía visible.", valor: "Prismari" },
            { texto: "El pulso innegable de la naturaleza: consumir, crecer y descomponerse.", valor: "Flosmarcitus" },
            { texto: "El eco de los héroes y eventos que estuvieron antes de nosotros, vivo en el presente.", valor: "Sapiéntium" },
            { texto: "El código fundamental o lenguaje de programación que dicta la realidad.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Si tuvieras un amuleto mágico personal, ¿qué forma tendría?",
        respuestas: [
            { texto: "Un anillo de oro fino con un sello para firmar contratos y cartas.", valor: "Plumargéntea" },
            { texto: "Un prisma de cristal puro que refracta la luz en colores deslumbrantes.", valor: "Prismari" },
            { texto: "Un hueso tallado o un vial de cristal con esencia turbia del pantano.", valor: "Flosmarcitus" },
            { texto: "Un relicario oxidado que perteneció a un emperador olvidado.", valor: "Sapiéntium" },
            { texto: "Un dodecaedro flotante que cambia de forma geométricamente mientras gira.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Un grupo de exploradores necesita tu ayuda para un viaje arriesgado.",
        respuestas: [
            { texto: "Acepto solo si me nombran el líder y portavoz oficial del grupo.", valor: "Plumargéntea" },
            { texto: "Acepto para documentar la expedición de formas artísticas e inspiradoras.", valor: "Prismari" },
            { texto: "Acepto como el encargado de supervivencia; alguien debe mantenerlos vivos cuando falte comida.", valor: "Flosmarcitus" },
            { texto: "Acepto para ser el guía que conoce los viejos caminos y leyendas locales.", valor: "Sapiéntium" },
            { texto: "Acepto como el navegante que traza la ruta más eficiente usando las estrellas.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "¿Qué opinas del 'caos'?",
        respuestas: [
            { texto: "Es una escalera. El caos desorienta a los débiles y da oportunidades a los astutos.", valor: "Plumargéntea" },
            { texto: "Es hermoso. El orden es sumamente aburrido; el caos es la cuna de la creación.", valor: "Prismari" },
            { texto: "Es una ilusión. Todo aparente caos es solo la naturaleza limpiando lo viejo para crear lo nuevo.", valor: "Flosmarcitus" },
            { texto: "Es peligroso. Por eso debemos aferrarnos a las lecciones del pasado para evitarlo a toda costa.", valor: "Sapiéntium" },
            { texto: "Es simplemente un patrón matemático masivo que nuestras mentes aún no logran descifrar.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "¿Cuál es el peor defecto que puede tener un compañero tuyo?",
        respuestas: [
            { texto: "La ingenuidad. Creer todo lo que le dicen sin cuestionar quién tiene segundas intenciones.", valor: "Plumargéntea" },
            { texto: "La represión. Seguir las reglas ciegamente y apagar su propia luz para encajar.", valor: "Prismari" },
            { texto: "La delicadeza extrema. No atreverse a ensuciarse las manos o asquearse con la naturaleza.", valor: "Flosmarcitus" },
            { texto: "La soberbia. Creer que lo saben todo sin honrar a quienes enseñaron y murieron antes que ellos.", valor: "Sapiéntium" },
            { texto: "La imprecisión. Aceptar aproximaciones o errores pequeños en lugar de buscar la exactitud.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Encuentras a una criatura herida en el borde del camino.",
        respuestas: [
            { texto: "Si es fuerte o útil, la sano para asegurarme de que me deba su lealtad eterna.", valor: "Plumargéntea" },
            { texto: "Me conmueve profundamente e intento curarla dándole de mi propia energía mágica.", valor: "Prismari" },
            { texto: "Evalúo si puede sobrevivir. Si es su hora, dejo que el ciclo natural siga y aprovecho sus restos.", valor: "Flosmarcitus" },
            { texto: "Intento identificar si pertenece a una especie en peligro de extinción mencionada en los tomos.", valor: "Sapiéntium" },
            { texto: "Aplico primeros auxilios de precisión milimétrica basándome en su anatomía y signos vitales.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "¿Cuál de estas cinco palabras te resulta más atractiva y poderosa?",
        respuestas: [
            { texto: "Influencia.", valor: "Plumargéntea" },
            { texto: "Pasión.", valor: "Prismari" },
            { texto: "Supervivencia.", valor: "Flosmarcitus" },
            { texto: "Legado.", valor: "Sapiéntium" },
            { texto: "Verdad.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Un misterioso vendedor te ofrece un libro cerrado con candado. ¿Qué crees que contiene?",
        respuestas: [
            { texto: "Los secretos más oscuros y debilidades de la gente poderosa de la ciudad.", valor: "Plumargéntea" },
            { texto: "Poemas e ilustraciones salvajes que alteran la mente y emociones de quien lo lee.", valor: "Prismari" },
            { texto: "Recetas prohibidas de toxinas y remedios extraídos de flora carnívora mortal.", valor: "Flosmarcitus" },
            { texto: "Las memorias perdidas y diarios del mismísimo fundador de la universidad.", valor: "Sapiéntium" },
            { texto: "La ecuación final que unifica y explica el comportamiento de los agujeros negros.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Durante un trabajo en equipo, uno de tus compañeros comete errores constantemente.",
        respuestas: [
            { texto: "Lo manipulo psicológicamente para que haga lo que quiero, o lo aparto del equipo discretamente.", valor: "Plumargéntea" },
            { texto: "Le doy ánimos exagerados y le recuerdo que el resultado no importa tanto como intentarlo.", valor: "Prismari" },
            { texto: "Lo reemplazo sin dudar. En la naturaleza, el eslabón débil debe ser cortado por el bien de la manada.", valor: "Flosmarcitus" },
            { texto: "Le cuento una anécdota histórica sobre alguien que superó exactamente el mismo problema.", valor: "Sapiéntium" },
            { texto: "Analizo detalladamente sus movimientos y le demuestro el fallo táctico o biomecánico que tiene.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "¿Cómo describirías tu sentido del humor?",
        respuestas: [
            { texto: "Sarcástico, agudo y a menudo construido a expensas de los demás o del contexto social.", valor: "Plumargéntea" },
            { texto: "Físico, ruidoso, absurdo y llevado a la máxima exageración.", valor: "Prismari" },
            { texto: "Humor negro, muy realista, donde la tragedia de la vida es el chiste principal.", valor: "Flosmarcitus" },
            { texto: "Chistes inteligentes, anécdotas con giros inesperados y referencias a eventos clásicos.", valor: "Sapiéntium" },
            { texto: "Juegos de palabras altamente complejos, paradojas lógicas y humor estrictamente intelectual.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Te invitan a una fiesta de gala con mucha gente. ¿Cuál es tu objetivo de la noche?",
        respuestas: [
            { texto: "Ser el centro de atención y cerrar por lo menos tres tratos importantes antes de irme.", valor: "Plumargéntea" },
            { texto: "Romper la pista de baile y dejar a todos boquiabiertos con mi estilo único.", valor: "Prismari" },
            { texto: "Quedarme cerca de la mesa de bocadillos, disfrutar los placeres físicos y observar a los demás.", valor: "Flosmarcitus" },
            { texto: "Encontrar a alguien interesante para debatir sobre literatura, mitología o historia antigua.", valor: "Sapiéntium" },
            { texto: "Contar a la gente, analizar el volumen de sonido y deducir los patrones de interacción del lugar.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Si tuvieras la vida eterna, ¿a qué la dedicarías?",
        respuestas: [
            { texto: "A construir un imperio en las sombras que mantenga el control mundial en mis manos para siempre.", valor: "Plumargéntea" },
            { texto: "A experimentar cada forma de arte, cada sensación y cada historia de amor posible en el universo.", valor: "Prismari" },
            { texto: "A volverme uno con la biósfera, observando de primera mano la evolución milenaria de las especies.", valor: "Flosmarcitus" },
            { texto: "A convertirme en el bibliotecario y cronista definitivo, salvaguardando toda la historia humana.", valor: "Sapiéntium" },
            { texto: "A tener por fin el tiempo suficiente para resolver y comprobar los enigmas matemáticos del cosmos.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Tienes que cruzar un puente de piedra que está custodiado por un enorme trol gruñón.",
        respuestas: [
            { texto: "Lo enredo en una conversación confusa y le hago aceptar un contrato verbal donde me cede el paso.", valor: "Plumargéntea" },
            { texto: "Le ofrezco una actuación mágica tan deslumbrante que se olvida de cobrarme y aplaude.", valor: "Prismari" },
            { texto: "Le ofrezco un trozo de carne o provisiones raras del pantano a cambio del derecho de paso.", valor: "Flosmarcitus" },
            { texto: "Recito las viejas leyes de cortesía de los troles de montaña que lo obligan culturalmente a dejarme pasar.", valor: "Sapiéntium" },
            { texto: "Calculo el ángulo ciego de su visión periférica y paso caminando justo por donde no puede verme.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "De las siguientes opciones, ¿qué aspecto de tu mente te gustaría mejorar a niveles sobrehumanos?",
        respuestas: [
            { texto: "Mi capacidad para leer las microexpresiones faciales y saber exactamente qué piensa alguien.", valor: "Plumargéntea" },
            { texto: "Mi facilidad para traducir exactamente la emoción que siento en mi pecho a una obra de arte externa.", valor: "Prismari" },
            { texto: "Mi tolerancia al dolor físico y mental para nunca rendirme sin importar el entorno.", valor: "Flosmarcitus" },
            { texto: "Mi memoria fotográfica, para jamás olvidar un rostro, una fecha o un dato importante.", valor: "Sapiéntium" },
            { texto: "Mi velocidad de procesamiento numérico para resolver problemas en milésimas de segundo.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Te topas con un espejo mágico que refleja tu mayor y más profundo deseo. ¿Qué ves?",
        respuestas: [
            { texto: "A mí mismo, rodeado de multitudes que esperan ansiosas mis órdenes y palabras.", valor: "Plumargéntea" },
            { texto: "Una versión de mí radiante de energía, terminando una obra maestra imposible.", valor: "Prismari" },
            { texto: "Un ecosistema perfecto, salvaje y próspero donde yo encajo sin perturbar la paz.", valor: "Flosmarcitus" },
            { texto: "A mí mismo en un gran salón, rodeado de antiguos sabios que me reconocen como un igual.", valor: "Sapiéntium" },
            { texto: "La fábrica misma del universo desplegándose frente a mí en códigos que entiendo al cien por ciento.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Llegas a la cima de una montaña y te encuentras frente a un paisaje natural absolutamente espectacular.",
        respuestas: [
            { texto: "Pienso en lo valioso que sería este terreno si yo controlara su acceso o recursos.", valor: "Plumargéntea" },
            { texto: "Grito de emoción y trato de grabar la sensación visceral del viento en mi memoria.", valor: "Prismari" },
            { texto: "Contemplo la cadena alimenticia en acción; me maravilla la rudeza del ciclo de supervivencia.", valor: "Flosmarcitus" },
            { texto: "Me pregunto qué antiguas civilizaciones o batallas épicas habrán ocurrido en este mismo sitio.", valor: "Sapiéntium" },
            { texto: "Admiro la proporción áurea, la simetría y las formas fractales en la disposición de las rocas.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Una rebelión ciudadana acaba de estallar en las calles de la capital.",
        respuestas: [
            { texto: "Me mantengo al margen evaluando quién ganará, para luego aliarme con el bando vencedor.", valor: "Plumargéntea" },
            { texto: "Salgo a las calles a marchar; la pasión y la energía de la multitud en movimiento me electrifican.", valor: "Prismari" },
            { texto: "Cierro mis puertas y aseguro mis raciones. El fuego consumirá lo que deba, yo sobreviviré.", valor: "Flosmarcitus" },
            { texto: "Corro a proteger los museos, estatuas y bibliotecas para que la furia no borre nuestro pasado.", valor: "Sapiéntium" },
            { texto: "Observo la formación de las masas e intento predecir estadísticamente cómo y cuándo terminará todo.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "En un duelo de hechicería real, ¿cuál sería tu estilo de magia definitivo?",
        respuestas: [
            { texto: "Maldiciones verbales que siembran dudas, obligando a mi oponente a rendirse antes de atacarme.", valor: "Plumargéntea" },
            { texto: "Ráfagas elementales puras de fuego y hielo que destrozan todo a su paso sin piedad.", valor: "Prismari" },
            { texto: "Venenos o magia de sangre que debilita a mi oponente mientras regenera mis propias heridas.", valor: "Flosmarcitus" },
            { texto: "Invocación de espíritus de guerreros de épocas pasadas para que luchen la batalla por mí.", valor: "Sapiéntium" },
            { texto: "Hechizos espaciales que alteran el tamaño de las cosas, volviéndome gigante o reduciendo al rival.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Si tuvieras que definir tu MAYOR fortaleza con honestidad brutal, sería...",
        respuestas: [
            { texto: "Mi carisma innegable y mi capacidad para que otros hagan mi voluntad sintiéndose felices por ello.", valor: "Plumargéntea" },
            { texto: "Mi intensidad emocional y mi capacidad de conectar y crear cosas fuera de lo común.", valor: "Prismari" },
            { texto: "Mi pragmatismo absoluto y mi estómago para hacer lo que otros consideran 'desagradable'.", valor: "Flosmarcitus" },
            { texto: "Mi dedicación a la verdad documental, mi memoria y mi inmenso respeto por el aprendizaje.", valor: "Sapiéntium" },
            { texto: "Mi cerebro analítico, que rara vez permite que los sentimientos nublen una decisión objetiva.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "¿Qué rincón de la universidad suena como el lugar ideal para pasar una tarde entera?",
        respuestas: [
            { texto: "El club de debate y oratoria, o la cafetería de élite donde van los estudiantes más populares.", valor: "Plumargéntea" },
            { texto: "Los estudios de arte, teatros y patios abiertos donde siempre hay música y gente ensayando.", valor: "Prismari" },
            { texto: "Los invernaderos cubiertos de lodo y los senderos oscuros del pantano detrás del campus.", valor: "Flosmarcitus" },
            { texto: "Los archivos polvorientos y las galerías de estatuas en los pisos más bajos de la biblioteca.", valor: "Sapiéntium" },
            { texto: "Los laboratorios de física avanzada y los jardines con recortes geométricamente perfectos.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Encuentras un artefacto capaz de viajar en el tiempo, pero solo tiene energía para un uso.",
        respuestas: [
            { texto: "Viajo cinco años al futuro para ver en qué debo invertir hoy y regresar siendo intocable.", valor: "Plumargéntea" },
            { texto: "Viajo al estreno de la sinfonía o la obra teatral más grande de la historia para sentir esa magia.", valor: "Prismari" },
            { texto: "No lo uso y lo destruyo. Alterar el curso de la naturaleza trae consecuencias ecológicas fatales.", valor: "Flosmarcitus" },
            { texto: "Viajo al pasado milenario para presenciar en vivo la fundación de la universidad y sus mitos.", valor: "Sapiéntium" },
            { texto: "En lugar de usarlo, lo desmonto para comprender la mecánica cuántica que lo hace funcionar.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "De las siguientes afirmaciones o filosofías, ¿cuál consideras la más cierta?",
        respuestas: [
            { texto: "La verdad no importa tanto como la persona que tiene el micrófono para contarla.", valor: "Plumargéntea" },
            { texto: "Vivir reprimiendo lo que sientes y lo que deseas hacer no es vivir realmente.", valor: "Prismari" },
            { texto: "Para que una vida continúe, otra debe ser consumida. Así es el equilibrio perfecto.", valor: "Flosmarcitus" },
            { texto: "Quien ignora o borra la historia está irremediablemente condenado a repetir sus peores fracasos.", valor: "Sapiéntium" },
            { texto: "Absolutamente todo en la existencia tiene una solución o explicación lógica si sabes buscarla.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Te piden diseñar y ordenar el uniforme de tu propia casa. ¿Cómo es?",
        respuestas: [
            { texto: "Impecablemente elegante, hecho a la medida, con colores sobrios que proyectan superioridad.", valor: "Plumargéntea" },
            { texto: "Totalmente extravagante, asimétrico y diseñado para dejar un rastro de movimiento visual.", valor: "Prismari" },
            { texto: "Súper práctico, lleno de bolsillos, resistente a las manchas y hecho de cuero y lino grueso.", valor: "Flosmarcitus" },
            { texto: "De corte clásico, incluyendo pergaminos atados al cinturón y túnicas de erudito antiguo.", valor: "Sapiéntium" },
            { texto: "Geométrico, limpio y con sutiles patrones de ilusiones ópticas matemáticas en la tela.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Estás caminando por el campus y un matón te desafía a gritos frente a una multitud.",
        respuestas: [
            { texto: "En lugar de pelear físicamente, lo destrozo con un insulto tan ingenioso que la multitud se ríe de él.", valor: "Plumargéntea" },
            { texto: "Acepto con una sonrisa maníaca y prometo a los espectadores un show de luces inolvidable.", valor: "Prismari" },
            { texto: "Lo ignoro. Pelear por ego no me da comida ni recursos, solo gasta energía vital.", valor: "Flosmarcitus" },
            { texto: "Acepto, pero le exijo que nos apeguemos a las reglas formales de duelo escritas en los tomos.", valor: "Sapiéntium" },
            { texto: "Evalúo su tamaño y postura. Si mi probabilidad de victoria es superior al 90%, ataco su punto ciego.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Si tuvieras que estudiar sin parar durante ocho horas seguidas, ¿qué te preparas para beber?",
        respuestas: [
            { texto: "Un espresso oscuro, amargo y de grano exclusivo que me mantenga alerta y dominante.", valor: "Plumargéntea" },
            { texto: "Una infusión efervescente de colores cambiantes que dispare mi imaginación al techo.", valor: "Prismari" },
            { texto: "Un té denso hecho con raíces crudas, hierbas del bosque y miel natural espesa.", valor: "Flosmarcitus" },
            { texto: "Un té tradicional preparado siguiendo exactamente un ritual de hace tres siglos.", valor: "Sapiéntium" },
            { texto: "Agua con la proporción exacta de electrolitos y cafeína para optimizar la sinapsis cerebral.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "Alguien te ofrece la respuesta de un examen extremadamente difícil con 0% de riesgo de que los atrapen.",
        respuestas: [
            { texto: "Acepto la respuesta y, de paso, guardo el secreto del que me la dio para chantajearlo si lo necesito.", valor: "Plumargéntea" },
            { texto: "La rechazo. Si no paso el examen con mi propia chispa y estilo, la calificación no vale nada.", valor: "Prismari" },
            { texto: "La tomo sin dudarlo. En la naturaleza los animales usan atajos para sobrevivir; yo haré lo mismo.", valor: "Flosmarcitus" },
            { texto: "Me ofendo profundamente. El honor académico y el camino tradicional del saber son sagrados.", valor: "Sapiéntium" },
            { texto: "La rechazo. Si hago trampa, los datos de mi evaluación final serán estadísticamente falsos.", valor: "Quandrix" }
        ]
    },
    {
        pregunta: "¿Qué es lo que verdaderamente esperas haber logrado el día que te gradúes de Strixhaven?",
        respuestas: [
            { texto: "Haber formado las conexiones necesarias para gobernar el gremio o la política de mi plano natal.", valor: "Plumargéntea" },
            { texto: "Tener el poder para asombrar y cambiar los corazones de miles con mi magia deslumbrante.", valor: "Prismari" },
            { texto: "Comprender la esencia absoluta de la vida para prolongar mi propia existencia frente a todo mal.", valor: "Flosmarcitus" },
            { texto: "Dominar la sabiduría completa de los que estuvieron antes de mí para proteger la historia de mi mundo.", valor: "Sapiéntium" },
            { texto: "Poseer el conocimiento puro para descifrar y manipular a voluntad las reglas físicas del universo.", valor: "Quandrix" }
        ]
    }
];