<?php

declare(strict_types=1);

namespace Componenta\CQRS\Command\Factory;

use Componenta\Config\ContainerValue;
use Componenta\CQRS\Command\Metadata\CommandMetadataProviderInterface;
use Componenta\CQRS\Command\Middleware\TransportMiddleware;
use Componenta\CQRS\Command\Transport\CommandSerializerInterface;
use Componenta\CQRS\Command\Transport\OperationContextSerializerInterface;
use Componenta\CQRS\Command\Transport\TransportRegistryInterface;

final class TransportMiddlewareFactory
{
    public function __invoke(ContainerValue $container): TransportMiddleware
    {
        return new TransportMiddleware(
            transports: $container->service(TransportRegistryInterface::class),
            serializer: $container->service(CommandSerializerInterface::class),
            metadata: $container->service(CommandMetadataProviderInterface::class),
            contextSerializer: $container->service(OperationContextSerializerInterface::class),
        );
    }
}
