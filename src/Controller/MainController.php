<?php

namespace App\Controller;

use App\Entity\PostResearchNews;
use App\Entity\OrgChart;

use App\Repository\OrgChartRepository;
use App\Repository\PostResearchNewsRepository;
use App\Repository\TamlabsRepository;
use App\Repository\ProgramsRepository;
use App\Repository\ProgArticleRepository;
use App\Repository\ArticleImageRepository;
use App\Repository\PoliciesRepository;
use App\Repository\FaqsRepository;

use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MainController extends AbstractController
{
    
    private $em;
    private $researchRepository;
    private $orgchartRepository;
    private $tamlabsRepository;
    private $programsRepository;
    private $progartcileRepository;
    private $articleimageRepository;
    private $policiesRepository;
    private $faqRepository;

    public function __construct(
        PostResearchNewsRepository $researchRepository, 
        OrgChartRepository $orgchartRepository,
        TamlabsRepository $tamlabsRepository,
        ProgramsRepository $programsRepository,
        ProgArticleRepository $progartcileRepository,
        ArticleImageRepository $articleimageRepository,
        PoliciesRepository $policiesRepository,
        FaqsRepository $faqRepository,
        EntityManagerInterface $em
        ) {
        $this->em = $em;
        $this->researchRepository = $researchRepository;
        $this->orgchartRepository = $orgchartRepository;
        $this->tamlabsRepository = $tamlabsRepository;
        $this->programsRepository = $programsRepository;
        $this->progartcileRepository = $progartcileRepository;
        $this->articleimageRepository = $articleimageRepository;
        $this->policiesRepository = $policiesRepository;
        $this->faqRepository = $faqRepository;
    }

    #[Route('/ftic', name: 'ftic_main')]
    public function index(): Response
    {
        $innovResearch = $this->orgchartRepository->findBy(['dept' => 3]);
        $innov = $this->orgchartRepository->findBy(['dept' => 1]);
        $research = $this->orgchartRepository->findBy(['dept' => 2]);

        $programs = $this->programsRepository->findBy(
            [],                 // where
            ['id' => 'DESC'],   // order by
            3,             // limit   
            0             // offset
        );
        
        $news = $this->researchRepository->findBy(
            [],                 // where
            ['id' => 'DESC'],   // order by
            3,             // limit   
            0             // offset
        );

        return $this->render('main/index.html.twig', [
            'innovResearch' => $innovResearch,
            'innov' => $innov,
            'research' => $research,
            'programs' => $programs,
            'news' => $news,
        ]);
    }

    #[Route('/ftic/facilities', name: 'ftic_facilities')]
    public function facilities(): Response
    {
        return $this->render('main/facilities.html.twig', [
            'controller_name' => 'MainController',
        ]);
    }

    # -- FOR FACILITIES --

    #[Route('/ftic/facilities/3d_printing', name: 'facilities_3dprint')]
    public function facilities_printing(): Response
    {
        return $this->render('main_contents/f_3dprint.html.twig', [
            'controller_name' => 'MainController',
        ]);
    }

    #[Route('/ftic/facilities/discussion_room', name: 'facilities_droom')]
    public function facilities_droom(): Response
    {
        return $this->render('main_contents/f_droom.html.twig', [
            'controller_name' => 'MainController',
        ]);
    }

    #[Route('/ftic/facilities/lounge_events', name: 'facilities_levents')]
    public function facilities_levents(): Response
    {
        return $this->render('main_contents/f_levents.html.twig', [
            'controller_name' => 'MainController',
        ]);
    }

    #[Route('/ftic/facilities/lounge_students', name: 'facilities_lstudents')]
    public function facilities_lstudents(): Response
    {
        return $this->render('main_contents/f_lstudents.html.twig', [
            'controller_name' => 'MainController',
        ]);
    }

    #[Route('/ftic/facilities/presentation_rooms', name: 'facilities_proom')]
    public function facilities_proom(): Response
    {
        return $this->render('main_contents/f_prooms.html.twig', [
            'controller_name' => 'MainController',
        ]);
    }

    #[Route('/ftic/facilities/reception', name: 'facilities_reception')]
    public function facilities_reception(): Response
    {
        return $this->render('main_contents/f_reception.html.twig', [
            'controller_name' => 'MainController',
        ]);
    }
    
    # -- END FOR FACILITIES --

    #[Route('/ftic/programs', name: 'ftic_programs')]
    public function programs(): Response
    {
        $programs = $this->programsRepository->findAll();

        return $this->render('main/programs.html.twig', [
            'programs' => $programs,
        ]);
    }

    #[Route('/ftic/program', name: 'ftic_program')]
    public function program(): Response
    {
        return $this->render('main/program.html.twig', [
            'controller_name' => 'MainController',
        ]);
    }

    #[Route('/ftic/gallery', name: 'ftic_gallery')]
    public function gallery(): Response
    {
        return $this->render('main/gallery.html.twig', [
            'controller_name' => 'MainController',
        ]);
    }

    #[Route('/ftic/tamlabs', name: 'ftic_tamlabs')]
    public function tamlabs(): Response
    {
        $teams = $this->tamlabsRepository->findAll();

        return $this->render('main/tamlabs.html.twig', [
            'teams' => $teams
        ]);
    }

    #[Route('/ftic/about', name: 'ftic_about')]
    public function about(): Response
    {
        $innovResearch = $this->orgchartRepository->findBy(['dept' => 3]);
        $innov = $this->orgchartRepository->findBy(['dept' => 1]);
        $research = $this->orgchartRepository->findBy(['dept' => 2]);

        return $this->render('main/about.html.twig', [
            'innovResearch' => $innovResearch,
            'innov' => $innov,
            'research' => $research,
        ]);
    }

    #[Route('/ftic/contact', name: 'ftic_contact')]
    public function contact(): Response
    {
        return $this->render('main/contact.html.twig', [
            'controller_name' => 'MainController',
        ]);
    }

    # - FAQs -

    #[Route('/ftic/faqs', name: 'ftic_faqs')]
    public function faqs(): Response
    {
        $faq = $this->faqRepository->findOneBy(['id' => 1]);

        return $this->render('main/faqs.html.twig', [
            'faq' => $faq,
        ]);
    }

    # - END FAQs -

    # -- NEWS --

    #[Route('/ftic/view_news', name: 'ftic_viewNews', methods: ['GET', 'POST'])]
    public function viewNews(Request $request): Response
    {
        
        $limit = (int) $request->get('limit', 15);
        $offset = (int) $request->get('offset', 0);

        $news = $this->researchRepository->findBy(
            [],                 // where
            ['date' => 'DESC'],   // order by
            $limit,             // limit   
            $offset             // offset
        );

        $newsCount = $this->researchRepository->findAll();
        $totalCount = count($newsCount);

        if ($request->isXmlHttpRequest()) {
            return $this->json(['allNews' => $news, 'totalCount' => $totalCount]);
        }

        return $this->render('main_contents/viewNews.html.twig', [
            'news' => $news,
            'totalCount' => $totalCount
        ]);
    }

    #[Route('/ftic/news/{id}', methods: ['GET'], name: 'ftic_viewSingleNews')]
    public function news($id): Response
    {
        $news = $this->researchRepository->find($id);

        return $this->render('main_contents/viewSingleNews.html.twig', [
            'news' => $news,
        ]);
    }

    # -- END NEWS --

    # -- PROGRAMS --

    #[Route('/ftic/view_program/{id}', methods: ['GET'], name: 'ftic_viewProgram')]
    public function viewProgram($id, Request $request, PaginatorInterface $paginator): Response
    {
        $program = $this->programsRepository->find($id);

        // Fetch the latest article for this program
        $latestArticle = $this->progartcileRepository->findOneBy(
                ['program' => $id], // filter by program
                ['id' => 'DESC']       // order by date descending
            );

        $latestArticleId = $latestArticle ? $latestArticle->getId() : null;

        $latestArticleImages = [];
        if ($latestArticleId) {
            $latestArticleImages = $this->articleimageRepository->findBy([
                'progarticle' => $latestArticleId
            ]);
        }

        // Query all articles for pagination
        $query = $this->progartcileRepository->createQueryBuilder('a')
            ->where('a.program = :program')
            ->setParameter('program', $id)
            ->orderBy('a.id', 'DESC')
            ->getQuery();

        $pagination = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1),
            3 // items per page
        );

        // Attach images to each article
        $articlesWithImages = [];
        foreach ($pagination->getItems() as $article) {
            $images = $this->articleimageRepository->findBy([
                'progarticle' => $article->getId(),
            ]);
            $articlesWithImages[] = [
                'article' => $article,
                'images' => $images,
            ];
        }

        // 🔹 If this is an AJAX request, render only the section
        if ($request->isXmlHttpRequest()) {
            return $this->render('main_contents/_articles_section.html.twig', [
                'articlesWithImages' => $articlesWithImages,
                'pagination' => $pagination,
                'program' => $program,               // <-- add this
            ]);
        }

        return $this->render('main_contents/viewProgram.html.twig', [
            'program' => $program,
            'latestArticle' => $latestArticle,
            'latestArticleImages' => $latestArticleImages,
            'articlesWithImages' => $articlesWithImages,
            'pagination' => $pagination,
        ]);
    }

    #[Route('/ftic/view_article/{id}', name: 'ftic_viewArticle')]
    public function viewArticle($id, Request $request, PaginatorInterface $paginator): Response
    {
        // Fetch the article by ID
        $article = $this->progartcileRepository->find($id);
        if (!$article) {
            throw $this->createNotFoundException('Article not found');
        }

        // Fetch images for this article
        $articleImages = $this->articleimageRepository->findBy([
            'progarticle' => $article->getId()
        ]);

        // Fetch the program for sidebar info
        $programofArticle = $article->getProgram();
        $program = $this->programsRepository->find($programofArticle);

        // // Optionally, fetch all articles if you want to list them too
        // $allArticles = $this->progartcileRepository->findBy(
        //     ['program' => $program], 
        //     ['id' => 'DESC'],        // Order by newest first
        //     3                        // Limit to 3 articles
        // );

        // $articlesWithImages = [];
        // foreach ($allArticles as $a) {
        //     $images = $this->articleimageRepository->findBy([
        //         'progarticle' => $a->getId()
        //     ]);

        //     $articlesWithImages[] = [
        //         'article' => $a,
        //         'images' => $images
        //     ];
        // }

        // Query all articles for pagination
        $query = $this->progartcileRepository->createQueryBuilder('a')
            ->where('a.program = :program')
            ->setParameter('program', $id)
            ->orderBy('a.id', 'DESC')
            ->getQuery();

        $pagination = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1),
            3 // items per page
        );

        // Attach images to each article
        $articlesWithImages = [];
        foreach ($pagination->getItems() as $article) {
            $images = $this->articleimageRepository->findBy([
                'progarticle' => $article->getId(),
            ]);
            $articlesWithImages[] = [
                'article' => $article,
                'images' => $images,
            ];
        }

        // 🔹 If this is an AJAX request, render only the section
        if ($request->isXmlHttpRequest()) {
            return $this->render('main_contents/_articles_section.html.twig', [
                'articlesWithImages' => $articlesWithImages,
                'pagination' => $pagination,
                'program' => $program,               // <-- add this
            ]);
        }

        return $this->render('main_contents/viewArticle.html.twig', [
            'program' => $program,
            'article' => $article,
            'articleImages' => $articleImages,
            'articlesWithImages' => $articlesWithImages,
            'pagination' => $pagination,
        ]);
    }

    # -- END PROGRAMS --
}
