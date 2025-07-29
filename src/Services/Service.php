<?php

namespace App\Services;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class Service
{
    public function getServices(): array
    {
        return [
            [
                'id' => 'hormonal-troubles',
                'class' => 'fa-solid fa-brain',
                'title' => 'Troubles hormonaux généraux',
                'image' => '/hormones.jpeg',
                'content' => <<<TEXT
Les troubles hormonaux peuvent affecter de nombreux aspects de votre santé et de votre bien-être. Notre équipe spécialisée propose un diagnostic complet des déséquilibres hormonaux grâce à des bilans approfondis incluant prises de sang spécialisées et imagerie médicale.

Nous accompagnons particulièrement les patients lors des transitions hormonales importantes de la vie, comme la ménopause chez la femme et l'andropause chez l'homme. Ces périodes nécessitent un suivi personnalisé pour maintenir une qualité de vie optimale.

Notre approche globale permet d'identifier les causes sous-jacentes des symptômes et de proposer des traitements adaptés à chaque patient, qu'il s'agisse de thérapies hormonales substitutives ou d'autres approches thérapeutiques.
TEXT
            ],
            [
                'id' => 'thyroid',
                'class' => 'fa-solid fa-heart',
                'title' => 'Pathologies de la thyroïde',
                'image' => '/Pathologies.jpg',
                'content' => <<<TEXT
La thyroïde, cette petite glande en forme de papillon située à la base du cou, joue un rôle crucial dans la régulation du métabolisme. Les pathologies thyroïdiennes sont parmi les troubles endocriniens les plus fréquents.

L'hypothyroïdie se manifeste par une fatigue chronique, une prise de poids, une frilosité et des troubles de la concentration. À l'inverse, l'hyperthyroïdie provoque une accélération du métabolisme avec palpitations, amaigrissement et nervosité.

Nous prenons en charge toutes les pathologies thyroïdiennes : goitres, nodules, maladies auto-immunes comme Hashimoto ou Basedow. Notre expertise inclut également le suivi post-opératoire et après traitement par iode radioactif, garantissant une prise en charge complète et personnalisée.
TEXT
            ],
            [
                'id' => 'diabetes',
                'class' => 'fa-solid fa-dna ',
                'title' => 'Diabète et métabolisme',
                'image' => '/Diabete.jpg',
                'content' => <<<TEXT
Le diabète est une maladie chronique qui nécessite une prise en charge globale et personnalisée. Nous accompagnons nos patients diabétiques de type 1 et 2 dans la gestion quotidienne de leur maladie, de l'initiation à l'insulinothérapie au suivi à long terme.

Notre approche préventive permet également de dépister et traiter le pré-diabète, retardant ou évitant l'évolution vers un diabète déclaré. Le suivi régulier de l'hémoglobine glyquée (HbA1c) et des glycémies permet d'ajuster les traitements.

L'éducation thérapeutique occupe une place centrale dans notre prise en charge. Nous formons nos patients à l'autosurveillance, à l'adaptation des doses d'insuline et à la gestion des situations particulières. Pour les femmes enceintes, nous assurons un suivi spécialisé du diabète gestationnel.
TEXT
            ],
            [
                'id' => 'obesity',
                'class' => 'fa-solid fa-scale-balanced',
                'title' => 'Obésité et troubles du poids',
                'image' => '/obese.jpg',
                'content' => <<<TEXT
L'obésité est une maladie complexe qui nécessite une approche multidisciplinaire. Notre équipe travaille en collaboration avec des diététiciens, des psychologues et des chirurgiens pour proposer une prise en charge globale et personnalisée.

Nous commençons par un bilan métabolique complet pour identifier les causes sous-jacentes de la prise de poids : troubles hormonaux, résistance à l'insuline, dysfonctionnements thyroïdiens. Cette approche permet de proposer des traitements ciblés.

Le suivi nutritionnel personnalisé s'accompagne de conseils en activité physique adaptée. Pour certains patients, nous évaluons l'indication d'une chirurgie bariatrique et assurons le suivi pré et post-opératoire. Notre objectif est d'accompagner chaque patient vers une perte de poids durable et une amélioration de sa qualité de vie.
TEXT
            ],
            [
                'id' => 'osteoporosis',
                'class' => 'fa-solid fa-bone',
                'title' => 'Ostéoporose et maladies osseuses',
                'image' => '/osteoporosis.jpg',
                'content' => <<<TEXT
L'ostéoporose, souvent appelée "maladie silencieuse", fragilise progressivement les os et augmente le risque de fractures. Cette pathologie touche particulièrement les femmes après la ménopause, mais peut également affecter les hommes.

Notre prise en charge débute par un bilan osseux complet incluant une densitométrie osseuse (DEXA scan) qui mesure précisément la densité minérale osseuse. Cet examen indolore permet de diagnostiquer l'ostéoporose avant même la survenue de fractures.

Nous proposons des traitements préventifs et curatifs adaptés à chaque patient : supplémentation en calcium et vitamine D, traitements médicamenteux spécifiques, conseils en activité physique. Le suivi régulier permet d'évaluer l'efficacité des traitements et d'adapter la prise en charge selon l'évolution de la maladie.
TEXT
            ],
            [
                'id' => 'adrenal',
                'class' => 'fa-solid fa-bolt',
                'title' => 'Troubles des glandes surrénales',
                'image' => '/glandes.jpeg',
                'content' => <<<TEXT
Les glandes surrénales, situées au-dessus des reins, produisent des hormones essentielles à la vie comme le cortisol et l'aldostérone. Les pathologies surrénaliennes, bien que rares, peuvent avoir des conséquences graves si elles ne sont pas diagnostiquées et traitées rapidement.

La maladie d'Addison correspond à une insuffisance surrénalienne qui se manifeste par une fatigue extrême, une perte de poids et une hyperpigmentation de la peau. À l'inverse, le syndrome de Cushing résulte d'un excès de cortisol provoquant une prise de poids, une hypertension et des troubles de l'humeur.

Notre expertise inclut également la prise en charge des tumeurs surrénaliennes, qu'elles soient bénignes ou malignes. Nous travaillons en étroite collaboration avec les chirurgiens et les oncologues pour assurer une prise en charge optimale de ces pathologies complexes.
TEXT
            ],
            [
                'id' => 'pituitary',
                'class' => 'fa-solid fa-eye',
                'title' => 'Maladies de l\'hypophyse',
                'image' => '/hypophyse.jpg',
                'content' => <<<TEXT
L'hypophyse, souvent appelée "glande maîtresse", contrôle la production de nombreuses hormones. Les pathologies hypophysaires peuvent donc avoir des répercussions sur l'ensemble du système endocrinien.

Les adénomes hypophysaires sont des tumeurs bénignes qui peuvent provoquer des troubles visuels par compression des nerfs optiques ou des dysfonctionnements hormonaux. L'hyperprolactinémie, par exemple, peut causer des troubles menstruels chez la femme et une diminution de la libido chez l'homme.

L'acromégalie, causée par un excès d'hormone de croissance, se manifeste par un élargissement progressif des extrémités et du visage. À l'inverse, le déficit en hormone de croissance chez l'adulte provoque fatigue, diminution de la masse musculaire et troubles de l'humeur. Notre prise en charge inclut le diagnostic par imagerie et dosages hormonaux, ainsi que le suivi des traitements médicamenteux ou chirurgicaux.
TEXT
            ],
            [
                'id' => 'growth',
                'class' => 'fa-solid fa-baby',
                'title' => 'Troubles de croissance et de puberté',
                'image' => '/croissance.jpg',
                'content' => <<<TEXT
La croissance et la puberté sont des étapes cruciales du développement de l'enfant et de l'adolescent. Notre consultation spécialisée en endocrinologie pédiatrique prend en charge les troubles de ces processus complexes.

Le retard de croissance peut avoir diverses causes : déficit en hormone de croissance, hypothyroïdie, malnutrition ou maladies chroniques. Une évaluation précoce permet de mettre en place des traitements adaptés pour optimiser le potentiel de croissance de l'enfant.

La puberté précoce, définie avant 8 ans chez la fille et 9 ans chez le garçon, nécessite une prise en charge spécialisée pour préserver la taille finale et l'équilibre psychologique. À l'inverse, un retard pubertaire peut nécessiter une stimulation hormonale. Notre approche bienveillante accompagne les familles dans ces moments délicats du développement.
TEXT
            ]
//             [
//                 'id' => 'reproduction',
//                 'class' => 'fa-solid fa-user',
//                 'title' => 'Troubles de la reproduction',
//                 'image' => 'images/services/reproduction.jpg',
//                 'content' => <<<TEXT
// Les troubles de la reproduction d'origine hormonale représentent une cause importante d'infertilité chez l'homme et la femme. Notre expertise permet de diagnostiquer et traiter ces dysfonctionnements pour restaurer la fertilité naturelle.

// Chez la femme, les troubles menstruels comme l'aménorrhée ou les cycles irréguliers peuvent révéler des pathologies comme le syndrome des ovaires polykystiques (SOPK). Cette affection, qui touche 5 à 10% des femmes en âge de procréer, associe troubles de l'ovulation, hyperandrogénie et résistance à l'insuline.

// L'infertilité masculine d'origine hormonale peut résulter de déficits en hormones gonadotropes ou en testostérone. Notre bilan complet permet d'identifier ces causes et de proposer des traitements hormonaux appropriés. Nous travaillons en étroite collaboration avec les centres de procréation médicalement assistée pour optimiser les chances de grossesse.
// TEXT
//             ],
        ];
    }
}
