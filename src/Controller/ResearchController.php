<?php

namespace App\Controller;

use App\Repository\OrgChartRepository;
use App\Repository\PostResearchNewsRepository;
use App\Repository\TamlabsRepository;
use App\Repository\ProgramsRepository;
use App\Repository\ProgArticleRepository;
use App\Repository\ArticleImageRepository;
use App\Repository\PoliciesRepository;
use App\Repository\IPropertyRepository;
use App\Repository\EthicsRepository;
use App\Repository\ActivitiesRepository;
use App\Repository\FaqsRepository;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ResearchController extends AbstractController
{
    private $em;
    private $researchRepository;
    private $orgchartRepository;
    private $tamlabsRepository;
    private $programsRepository;
    private $progartcileRepository;
    private $articleimageRepository;
    private $policiesRepository;
    private $propertyRepository;
    private $ethicsRepository;
    private $actRepository;
    private $faqRepository;

    public function __construct(
        PostResearchNewsRepository $researchRepository, 
        OrgChartRepository $orgchartRepository,
        TamlabsRepository $tamlabsRepository,
        ProgramsRepository $programsRepository,
        ProgArticleRepository $progartcileRepository,
        ArticleImageRepository $articleimageRepository,
        PoliciesRepository $policiesRepository,
        IPropertyRepository $propertyRepository,
        EthicsRepository $ethicsRepository,
        ActivitiesRepository $actRepository,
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
        $this->propertyRepository = $propertyRepository;
        $this->ethicsRepository = $ethicsRepository;
        $this->actRepository = $actRepository;
        $this->faqRepository = $faqRepository;
    }

    #[Route('/research', name: 'research_main')]
    public function index(): Response
    {
        return $this->render('research/index.html.twig', [
            'controller_name' => 'ResearchController',
        ]);
    }

    #[Route('/research/research_agenda', name: 'research_agenda')]
    public function agenda(): Response
    {
        return $this->render('research/agenda.html.twig', [
            'controller_name' => 'ResearchController',
        ]);
    }

    # - ACTIVITIES -

    #[Route('/research/activities', name: 'research_activities')]
    public function activities(): Response
    {
        $act = $this->actRepository->findOneBy(['id' => 1]);

        return $this->render('research/activities.html.twig', [
            'act' => $act,
        ]);

        // return $this->render('research/activities.html.twig', [
        //     'controller_name' => 'ResearchController',
        // ]);
    }

    # - END ACTIVITIES -

    # - ETHICS -
    
    #[Route('/research/ethics', name: 'research_ethics')]
    public function ethics(): Response
    {
        $ethics = $this->ethicsRepository->findOneBy(['id' => 1]);

        return $this->render('research/ethics.html.twig', [
            'ethics' => $ethics,
        ]);
    }

    # - END ETHICS -

    # - INTELLECTUAL PROPERTY -
    
    #[Route('/research/intellectual_property', name: 'research_iproperty')]
    public function iProperty(): Response
    {
        $ip = $this->propertyRepository->findOneBy(['id' => 1]);

        return $this->render('research/iproperty.html.twig', [
            'ip' => $ip,
        ]);
    }

    # - END INTELLECTUAL PROPERTY -

    # - POLICIES AND PROCEDURES -

    #[Route('/research/view_gpp', name: 'research_viewGpp', methods: ['GET', 'POST'])]
    public function viewGpp(Request $request): Response
    {
        // $gpp = $this->policiesRepository->findAll();
        // $gpp = $this->policiesRepository->findBy(['id' => 1]);

        $gpp = $this->policiesRepository->findOneBy(['id' => 1]);

        return $this->render('research/viewGpp.html.twig', [
            'gpp' => $gpp
        ]);
    }

    # - END GPP -

    
    // #[Route('/view_news', name: 'view_news')]
    // public function viewNews(): Response
    // {
    //     $news = $this->em->getRepository(PostResearchNews::class)->findAll();

    //     return $this->render('research/viewNews.html.twig', [
    //         'news' => $news,
    //     ]);
    // }
    
    // #[Route('/create_research', name: 'create_research')]
    // public function createResearch(Request $request)
    // {
    //     $postResearch = new PostResearchNews();
    //     $form = $this->createForm(PostResearchNewsType::class, $postResearch);
    //     $form->handleRequest($request);

    //     if($form->isSubmitted() && $form->isValid()) {
    //         // dd($postResearch);
    //         $this->em->persist($postResearch);
    //         $this->em->flush();

    //         $this->addFlash('message', 'News Added!');
    //         return $this->redirectToRoute('create_research');
    //     }

    //     return $this->render('research/postResearch.html.twig', [
    //         'form_r' => $form->createView()
    //     ]);
    // }

    // #[Route('/edit_research/{id}', name: 'edit_research')]
    // public function editResearch(Request $request, $id)
    // {
    //     // dd($id);
    //     $news = $this->em->getRepository(PostResearchNews::class)->find($id);
    //     $form = $this->createForm(PostResearchNewsType::class, $news);
    //     $form->handleRequest($request);

    //     if($form->isSubmitted() && $form->isValid()) {
    //         // dd($postResearch);
    //         $this->em->persist($news);
    //         $this->em->flush();

    //         $this->addFlash('message', 'News Updated!');
    //         return $this->redirectToRoute('view_news');
    //     }

    //     return $this->render('research/postResearch.html.twig', [
    //         'form_r' => $form->createView()
    //     ]);
    // }
    

    // #[Route('/delete_research/{id}', name: 'delete_research')]
    // public function deleteResearch($id)
    // {
    //     // dd($id);
    //     $news = $this->em->getRepository(PostResearchNews::class)->find($id);

    //     $this->em->remove($news);
    //     $this->em->flush();
        
    //     $this->addFlash('message', 'News Deleted!');
    //     return $this->redirectToRoute('view_news');
    // }
}
