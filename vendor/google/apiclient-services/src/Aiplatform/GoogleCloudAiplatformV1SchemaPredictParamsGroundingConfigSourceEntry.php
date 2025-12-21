<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPredictParamsGroundingConfigSourceEntry extends \Google\Model
{
  public const TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const TYPE_WEB = 'WEB';
  
  public const TYPE_ENTERPRISE = 'ENTERPRISE';
  
  public const TYPE_VERTEX_AI_SEARCH = 'VERTEX_AI_SEARCH';
  
  public const TYPE_INLINE = 'INLINE';
  
  public $enterpriseDatastore;
  
  public $inlineContext;
  
  public $type;
  
  public $vertexAiSearchDatastore;

  
  public function setEnterpriseDatastore($enterpriseDatastore)
  {
    $this->enterpriseDatastore = $enterpriseDatastore;
  }
  
  public function getEnterpriseDatastore()
  {
    return $this->enterpriseDatastore;
  }
  
  public function setInlineContext($inlineContext)
  {
    $this->inlineContext = $inlineContext;
  }
  
  public function getInlineContext()
  {
    return $this->inlineContext;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setVertexAiSearchDatastore($vertexAiSearchDatastore)
  {
    $this->vertexAiSearchDatastore = $vertexAiSearchDatastore;
  }
  
  public function getVertexAiSearchDatastore()
  {
    return $this->vertexAiSearchDatastore;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaPredictParamsGroundingConfigSourceEntry::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPredictParamsGroundingConfigSourceEntry');
