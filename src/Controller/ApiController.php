<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;

class ApiController extends AbstractController
{
    protected int $statusCode = 200;

    public function __construct(
        protected SerializerInterface $serializer
    ) {
    }

    protected function getStatusCode(): int
    {
        return $this->statusCode;
    }

    protected function setStatusCode(int $statusCode): self
    {
        $this->statusCode = $statusCode;
        return $this;
    }

    /**
     * Returns a JSON response with data
     */
    protected function response($data, array $groups = null, array $headers = []): Response
    {
        $context = [
            'circular_reference_handler' => function ($object) {
                return $object->getId();
            },
        ];

        if ($groups !== null) {
            $context['groups'] = $groups;
        }

        $json = $this->serializer->serialize($data, 'json', $context);
        
        return new Response($json, $this->getStatusCode(), array_merge([
            'Content-Type' => 'application/json'
        ], $headers));
    }

    /**
     * Returns a JSON response with success message and optional data
     */
    protected function respondWithSuccess(string $message, $data = null, array $headers = [], bool $onlyTableFields = false): Response
    {
        $responseData = [
            'success' => true,
            'message' => $message,
        ];

        if ($data !== null) {
            $responseData['data'] = $data;
        }

        $context = [
            'circular_reference_handler' => function ($object) {
                return $object->getId();
            },
        ];

        if ($onlyTableFields && $data !== null) {
            $context = $this->getTableFieldsOnlyContext($data, $context);
        }

        $json = $this->serializer->serialize($responseData, 'json', $context);
        
        return new Response($json, $this->getStatusCode(), array_merge([
            'Content-Type' => 'application/json'
        ], $headers));
    }

    /**
     * Create a context that includes only the table fields (without relationship objects).
     */
    private function getTableFieldsOnlyContext($data, array $context): array
    {
        $sample = is_array($data) && !empty($data) ? $data[0] : $data;
        
        if ($sample === null || !is_object($sample)) {
            return $context;
        }

        $className = get_class($sample);
        
        $tableFields = [
            'App\Entity\Task' => ['id', 'title', 'description', 'status', 'createdAt', 'dueDate', 'projectId', 'assignedUserId'],
            'App\Entity\Project' => ['id', 'name', 'description', 'startDate', 'endDate'],
            'App\Entity\User' => ['id', 'name', 'email', 'role'],
        ];

        if (isset($tableFields[$className])) {
            $context[AbstractNormalizer::ATTRIBUTES] = $tableFields[$className];
        }

        return $context;
    }

    /**
     * Returns a JSON response with errors
     */
    protected function respondWithErrors(string $message, array $headers = []): JsonResponse
    {
        $data = [
            'success' => false,
            'message' => $message,
        ];

        return new JsonResponse($data, $this->getStatusCode(), $headers);
    }

    /**
     * Returns a 401 Unauthorized response
     */
    protected function respondUnauthorized(string $message = 'Not authorized!'): JsonResponse
    {
        return $this->setStatusCode(401)->respondWithErrors($message);
    }

    /**
     * Returns a 403 Forbidden response
     */
    protected function respondForbidden(string $message = 'Forbidden!'): JsonResponse
    {
        return $this->setStatusCode(403)->respondWithErrors($message);
    }

    /**
     * Returns a 404 Not Found response
     */
    protected function respondNotFound(string $message = 'Not found!'): JsonResponse
    {
        return $this->setStatusCode(404)->respondWithErrors($message);
    }

    /**
     * Returns a 422 Validation Error response
     */
    protected function respondValidationError(string $message = 'Validation errors'): JsonResponse
    {
        return $this->setStatusCode(422)->respondWithErrors($message);
    }

    /**
     * Returns a 201 Created response
     */
    protected function respondCreated($data = null, string $message = null): Response
    {
        $this->setStatusCode(201);
        
        if ($message !== null) {
            return $this->respondWithSuccess($message, $data);
        }
        
        return $this->response($data);
    }
}

