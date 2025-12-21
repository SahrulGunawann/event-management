<?php


namespace Google\Service\Integrations;

class GoogleCloudConnectorsV1EventingConfigDeadLetterConfig extends \Google\Model
{
  
  public $projectId;
  
  public $topic;

  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setTopic($topic)
  {
    $this->topic = $topic;
  }
  
  public function getTopic()
  {
    return $this->topic;
  }
}


class_alias(GoogleCloudConnectorsV1EventingConfigDeadLetterConfig::class, 'Google_Service_Integrations_GoogleCloudConnectorsV1EventingConfigDeadLetterConfig');
