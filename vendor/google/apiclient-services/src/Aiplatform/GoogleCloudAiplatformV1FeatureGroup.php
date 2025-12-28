<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FeatureGroup extends \Google\Model
{
  
  public const SERVICE_AGENT_TYPE_SERVICE_AGENT_TYPE_UNSPECIFIED = 'SERVICE_AGENT_TYPE_UNSPECIFIED';
  
  public const SERVICE_AGENT_TYPE_SERVICE_AGENT_TYPE_PROJECT = 'SERVICE_AGENT_TYPE_PROJECT';
  
  public const SERVICE_AGENT_TYPE_SERVICE_AGENT_TYPE_FEATURE_GROUP = 'SERVICE_AGENT_TYPE_FEATURE_GROUP';
  protected $bigQueryType = GoogleCloudAiplatformV1FeatureGroupBigQuery::class;
  protected $bigQueryDataType = '';
  
  public $createTime;
  
  public $description;
  
  public $etag;
  
  public $labels;
  
  public $name;
  
  public $serviceAccountEmail;
  
  public $serviceAgentType;
  
  public $updateTime;

  
  public function setBigQuery(GoogleCloudAiplatformV1FeatureGroupBigQuery $bigQuery)
  {
    $this->bigQuery = $bigQuery;
  }
  
  public function getBigQuery()
  {
    return $this->bigQuery;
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
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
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
  
  public function setServiceAccountEmail($serviceAccountEmail)
  {
    $this->serviceAccountEmail = $serviceAccountEmail;
  }
  
  public function getServiceAccountEmail()
  {
    return $this->serviceAccountEmail;
  }
  
  public function setServiceAgentType($serviceAgentType)
  {
    $this->serviceAgentType = $serviceAgentType;
  }
  
  public function getServiceAgentType()
  {
    return $this->serviceAgentType;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudAiplatformV1FeatureGroup::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FeatureGroup');
