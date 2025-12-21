<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1IssueModelLabelStats extends \Google\Model
{
  
  public $analyzedConversationsCount;
  protected $issueStatsType = GoogleCloudContactcenterinsightsV1alpha1IssueModelLabelStatsIssueStats::class;
  protected $issueStatsDataType = 'map';
  
  public $unclassifiedConversationsCount;

  
  public function setAnalyzedConversationsCount($analyzedConversationsCount)
  {
    $this->analyzedConversationsCount = $analyzedConversationsCount;
  }
  
  public function getAnalyzedConversationsCount()
  {
    return $this->analyzedConversationsCount;
  }
  
  public function setIssueStats($issueStats)
  {
    $this->issueStats = $issueStats;
  }
  
  public function getIssueStats()
  {
    return $this->issueStats;
  }
  
  public function setUnclassifiedConversationsCount($unclassifiedConversationsCount)
  {
    $this->unclassifiedConversationsCount = $unclassifiedConversationsCount;
  }
  
  public function getUnclassifiedConversationsCount()
  {
    return $this->unclassifiedConversationsCount;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1IssueModelLabelStats::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1IssueModelLabelStats');
