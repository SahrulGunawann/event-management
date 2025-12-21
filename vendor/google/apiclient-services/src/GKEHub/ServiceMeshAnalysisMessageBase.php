<?php


namespace Google\Service\GKEHub;

class ServiceMeshAnalysisMessageBase extends \Google\Model
{
  
  public const LEVEL_LEVEL_UNSPECIFIED = 'LEVEL_UNSPECIFIED';
  
  public const LEVEL_ERROR = 'ERROR';
  
  public const LEVEL_WARNING = 'WARNING';
  
  public const LEVEL_INFO = 'INFO';
  
  public $documentationUrl;
  
  public $level;
  protected $typeType = ServiceMeshType::class;
  protected $typeDataType = '';

  
  public function setDocumentationUrl($documentationUrl)
  {
    $this->documentationUrl = $documentationUrl;
  }
  
  public function getDocumentationUrl()
  {
    return $this->documentationUrl;
  }
  
  public function setLevel($level)
  {
    $this->level = $level;
  }
  
  public function getLevel()
  {
    return $this->level;
  }
  
  public function setType(ServiceMeshType $type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(ServiceMeshAnalysisMessageBase::class, 'Google_Service_GKEHub_ServiceMeshAnalysisMessageBase');
