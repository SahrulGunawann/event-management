<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainIssueModelLabelStatsIssueStats extends \Google\Model
{
  
  public $displayName;
  
  public $issue;
  
  public $labeledConversationsCount;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setIssue($issue)
  {
    $this->issue = $issue;
  }
  
  public function getIssue()
  {
    return $this->issue;
  }
  
  public function setLabeledConversationsCount($labeledConversationsCount)
  {
    $this->labeledConversationsCount = $labeledConversationsCount;
  }
  
  public function getLabeledConversationsCount()
  {
    return $this->labeledConversationsCount;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainIssueModelLabelStatsIssueStats::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainIssueModelLabelStatsIssueStats');
