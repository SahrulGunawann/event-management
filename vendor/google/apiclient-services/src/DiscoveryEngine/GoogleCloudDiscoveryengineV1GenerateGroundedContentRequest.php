<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1GenerateGroundedContentRequest extends \Google\Collection
{
  protected $collection_key = 'contents';
  protected $contentsType = GoogleCloudDiscoveryengineV1GroundedGenerationContent::class;
  protected $contentsDataType = 'array';
  protected $generationSpecType = GoogleCloudDiscoveryengineV1GenerateGroundedContentRequestGenerationSpec::class;
  protected $generationSpecDataType = '';
  protected $groundingSpecType = GoogleCloudDiscoveryengineV1GenerateGroundedContentRequestGroundingSpec::class;
  protected $groundingSpecDataType = '';
  protected $systemInstructionType = GoogleCloudDiscoveryengineV1GroundedGenerationContent::class;
  protected $systemInstructionDataType = '';
  
  public $userLabels;

  
  public function setContents($contents)
  {
    $this->contents = $contents;
  }
  
  public function getContents()
  {
    return $this->contents;
  }
  
  public function setGenerationSpec(GoogleCloudDiscoveryengineV1GenerateGroundedContentRequestGenerationSpec $generationSpec)
  {
    $this->generationSpec = $generationSpec;
  }
  
  public function getGenerationSpec()
  {
    return $this->generationSpec;
  }
  
  public function setGroundingSpec(GoogleCloudDiscoveryengineV1GenerateGroundedContentRequestGroundingSpec $groundingSpec)
  {
    $this->groundingSpec = $groundingSpec;
  }
  
  public function getGroundingSpec()
  {
    return $this->groundingSpec;
  }
  
  public function setSystemInstruction(GoogleCloudDiscoveryengineV1GroundedGenerationContent $systemInstruction)
  {
    $this->systemInstruction = $systemInstruction;
  }
  
  public function getSystemInstruction()
  {
    return $this->systemInstruction;
  }
  
  public function setUserLabels($userLabels)
  {
    $this->userLabels = $userLabels;
  }
  
  public function getUserLabels()
  {
    return $this->userLabels;
  }
}


class_alias(GoogleCloudDiscoveryengineV1GenerateGroundedContentRequest::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1GenerateGroundedContentRequest');
