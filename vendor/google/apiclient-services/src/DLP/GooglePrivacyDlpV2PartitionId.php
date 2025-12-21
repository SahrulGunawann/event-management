<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2PartitionId extends \Google\Model
{
  
  public $namespaceId;
  
  public $projectId;

  
  public function setNamespaceId($namespaceId)
  {
    $this->namespaceId = $namespaceId;
  }
  
  public function getNamespaceId()
  {
    return $this->namespaceId;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
}


class_alias(GooglePrivacyDlpV2PartitionId::class, 'Google_Service_DLP_GooglePrivacyDlpV2PartitionId');
