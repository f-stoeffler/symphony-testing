<?php

namespace App\Controller\Api;

use App\Entity\Product;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Symfony\Component\Serializer\SerializerInterface;

final class ProductController extends AbstractController
{
    #[Route('/api/products', name: 'app_api_product', methods: ["GET"])]
    public function index(EntityManagerInterface $em, SerializerInterface $serializer): JsonResponse
    {
        $products = $em->getRepository(Product::class)->findAll();
        $json_content = $serializer->serialize($products, "json");

        // return $this->json($products);

        return JsonResponse::fromJsonString($json_content);
    }

    #[Route('/api/products/{id}', methods: ["GET"])]
    public function show(Product $product): JsonResponse
    {

        return $this->json($product);
    }
    
    #[Route('/api/products/create', methods: ["POST"])]
    public function create(Request $request, SerializerInterface $serializer, EntityManagerInterface $em): JsonResponse
    {
        $content = $request->getContent();

        $product = $serializer->deserialize($content, Product::class, "json");

        $em->persist($product);
        $em->flush();

        return $this->json($product, 201);
    }
}
