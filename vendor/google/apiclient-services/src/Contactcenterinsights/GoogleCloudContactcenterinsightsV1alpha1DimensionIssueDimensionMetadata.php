<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1DimensionIssueDimensionMetadata extends \Google\Model
{
  
  public $issueDisplayName;
  
  public $issueId;
  
  public $issueModelId;

  
  public function setIssueDisplayName($issueDisplayName)
  {
    $this->issueDisplayName = $issueDisplayName;
  }
  
  public function getIssueDisplayName()
  {
    return $this->issueDisplayName;
  }
  
  public function setIssueId($issueId)
  {
    $this->issueId = $issueId;
  }
  
  public function getIssueId()
  {
    return $this->issueId;
  }
  
  public function setIssueModelId($issueModelId)
  {
    $this->issueModelId = $issueModelId;
  }
  
  public function getIssueModelId()
  {
    return $this->issueModelId;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1DimensionIssueDimensionMetadata::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1DimensionIssueDimensionMetadata');
