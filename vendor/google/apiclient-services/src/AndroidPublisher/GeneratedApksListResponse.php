<?php


namespace Google\Service\AndroidPublisher;

class GeneratedApksListResponse extends \Google\Collection
{
  protected $collection_key = 'generatedApks';
  protected $generatedApksType = GeneratedApksPerSigningKey::class;
  protected $generatedApksDataType = 'array';

  
  public function setGeneratedApks($generatedApks)
  {
    $this->generatedApks = $generatedApks;
  }
  
  public function getGeneratedApks()
  {
    return $this->generatedApks;
  }
}


class_alias(GeneratedApksListResponse::class, 'Google_Service_AndroidPublisher_GeneratedApksListResponse');
