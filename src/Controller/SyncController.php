<?php

namespace Roderik\MagentoBundle\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Roderik\MagentoBundle\Entity\IncomingSync;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class SyncController extends AbstractController
{
    public function __construct(
        private readonly EntityManagerInterface $em
    ) {
    }

    #[Route('/api/magento/sync', name: 'roderik_magento_sync', methods: ['POST'])]
    public function sync(Request $request): JsonResponse
    {
        // Beveiligd door OAuth2 via league/oauth2-server-bundle (zie security.yaml)
        $payload = json_decode($request->getContent(), true);

        if (!isset($payload['entity'], $payload['event'], $payload['data'])) {
            return new JsonResponse(['error' => 'Ongeldige payload'], 400);
        }

        $sync = new IncomingSync();
        $sync->setEntity($payload['entity']);
        $sync->setEvent($payload['event']);
        $sync->setTimestamp((int)($payload['timestamp'] ?? time()));
        $sync->setData($payload['data']);

        $this->em->persist($sync);
        $this->em->flush();

        // Optioneel: dispatch een event zodat je eigen listeners de verwerking kunnen doen
        // $this->eventDispatcher->dispatch(new MagentoSyncReceivedEvent($sync));

        return new JsonResponse([
            'status' => 'received',
            'id' => $sync->getId(),
        ], 201);
    }
}
