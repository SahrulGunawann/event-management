<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GenerateMemoriesRequest extends \Google\Model
{
  protected $directContentsSourceType = GoogleCloudAiplatformV1GenerateMemoriesRequestDirectContentsSource::class;
  protected $directContentsSourceDataType = '';
  protected $directMemoriesSourceType = GoogleCloudAiplatformV1GenerateMemoriesRequestDirectMemoriesSource::class;
  protected $directMemoriesSourceDataType = '';
  
  public $disableConsolidation;
  
  public $disableMemoryRevisions;
  
  public $revisionExpireTime;
  
  public $revisionLabels;
  
  public $revisionTtl;
  
  public $scope;
  protected $vertexSessionSourceType = GoogleCloudAiplatformV1GenerateMemoriesRequestVertexSessionSource::class;
  protected $vertexSessionSourceDataType = '';

  
  public function setDirectContentsSource(GoogleCloudAiplatformV1GenerateMemoriesRequestDirectContentsSource $directContentsSource)
  {
    $this->directContentsSource = $directContentsSource;
  }
  
  public function getDirectContentsSource()
  {
    return $this->directContentsSource;
  }
  
  public function setDirectMemoriesSource(GoogleCloudAiplatformV1GenerateMemoriesRequestDirectMemoriesSource $directMemoriesSource)
  {
    $this->directMemoriesSource = $directMemoriesSource;
  }
  
  public function getDirectMemoriesSource()
  {
    return $this->directMemoriesSource;
  }
  
  public function setDisableConsolidation($disableConsolidation)
  {
    $this->disableConsolidation = $disableConsolidation;
  }
  
  public function getDisableConsolidation()
  {
    return $this->disableConsolidation;
  }
  
  public function setDisableMemoryRevisions($disableMemoryRevisions)
  {
    $this->disableMemoryRevisions = $disableMemoryRevisions;
  }
  
  public function getDisableMemoryRevisions()
  {
    return $this->disableMemoryRevisions;
  }
  
  public function setRevisionExpireTime($revisionExpireTime)
  {
    $this->revisionExpireTime = $revisionExpireTime;
  }
  
  public function getRevisionExpireTime()
  {
    return $this->revisionExpireTime;
  }
  
  public function setRevisionLabels($revisionLabels)
  {
    $this->revisionLabels = $revisionLabels;
  }
  
  public function getRevisionLabels()
  {
    return $this->revisionLabels;
  }
  
  public function setRevisionTtl($revisionTtl)
  {
    $this->revisionTtl = $revisionTtl;
  }
  
  public function getRevisionTtl()
  {
    return $this->revisionTtl;
  }
  
  public function setScope($scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
  
  public function setVertexSessionSource(GoogleCloudAiplatformV1GenerateMemoriesRequestVertexSessionSource $vertexSessionSource)
  {
    $this->vertexSessionSource = $vertexSessionSource;
  }
  
  public function getVertexSessionSource()
  {
    return $this->vertexSessionSource;
  }
}


class_alias(GoogleCloudAiplatformV1GenerateMemoriesRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GenerateMemoriesRequest');
