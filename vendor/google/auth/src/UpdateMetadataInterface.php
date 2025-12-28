<?php


namespace Google\Auth;


interface UpdateMetadataInterface
{
    const AUTH_METADATA_KEY = 'authorization';

    
    public function updateMetadata(
        $metadata,
        $authUri = null,
        ?callable $httpHandler = null
    );
}
