<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1GenerateGroundedContentRequestGroundingSourceInlineSource extends \Google\Collection
{
  protected $collection_key = 'groundingFacts';
  
  public $attributes;
  protected $groundingFactsType = GoogleCloudDiscoveryengineV1GroundingFact::class;
  protected $groundingFactsDataType = 'array';

  
  public function setAttributes($attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setGroundingFacts($groundingFacts)
  {
    $this->groundingFacts = $groundingFacts;
  }
  
  public function getGroundingFacts()
  {
    return $this->groundingFacts;
  }
}


class_alias(GoogleCloudDiscoveryengineV1GenerateGroundedContentRequestGroundingSourceInlineSource::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1GenerateGroundedContentRequestGroundingSourceInlineSource');
