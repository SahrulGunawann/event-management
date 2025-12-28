<?php


namespace Google\Service\Backupdr;

class FetchAccessTokenRequest extends \Google\Model
{
  
  public $generationId;

  
  public function setGenerationId($generationId)
  {
    $this->generationId = $generationId;
  }
  
  public function getGenerationId()
  {
    return $this->generationId;
  }
}


class_alias(FetchAccessTokenRequest::class, 'Google_Service_Backupdr_FetchAccessTokenRequest');
