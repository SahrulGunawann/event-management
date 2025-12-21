<?php


namespace Google\Service\ApigeeRegistry;

class ApiDeployment extends \Google\Model
{
  
  public $accessGuidance;
  
  public $annotations;
  
  public $apiSpecRevision;
  
  public $createTime;
  
  public $description;
  
  public $displayName;
  
  public $endpointUri;
  
  public $externalChannelUri;
  
  public $intendedAudience;
  
  public $labels;
  
  public $name;
  
  public $revisionCreateTime;
  
  public $revisionId;
  
  public $revisionUpdateTime;

  
  public function setAccessGuidance($accessGuidance)
  {
    $this->accessGuidance = $accessGuidance;
  }
  
  public function getAccessGuidance()
  {
    return $this->accessGuidance;
  }
  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setApiSpecRevision($apiSpecRevision)
  {
    $this->apiSpecRevision = $apiSpecRevision;
  }
  
  public function getApiSpecRevision()
  {
    return $this->apiSpecRevision;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEndpointUri($endpointUri)
  {
    $this->endpointUri = $endpointUri;
  }
  
  public function getEndpointUri()
  {
    return $this->endpointUri;
  }
  
  public function setExternalChannelUri($externalChannelUri)
  {
    $this->externalChannelUri = $externalChannelUri;
  }
  
  public function getExternalChannelUri()
  {
    return $this->externalChannelUri;
  }
  
  public function setIntendedAudience($intendedAudience)
  {
    $this->intendedAudience = $intendedAudience;
  }
  
  public function getIntendedAudience()
  {
    return $this->intendedAudience;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRevisionCreateTime($revisionCreateTime)
  {
    $this->revisionCreateTime = $revisionCreateTime;
  }
  
  public function getRevisionCreateTime()
  {
    return $this->revisionCreateTime;
  }
  
  public function setRevisionId($revisionId)
  {
    $this->revisionId = $revisionId;
  }
  
  public function getRevisionId()
  {
    return $this->revisionId;
  }
  
  public function setRevisionUpdateTime($revisionUpdateTime)
  {
    $this->revisionUpdateTime = $revisionUpdateTime;
  }
  
  public function getRevisionUpdateTime()
  {
    return $this->revisionUpdateTime;
  }
}


class_alias(ApiDeployment::class, 'Google_Service_ApigeeRegistry_ApiDeployment');
