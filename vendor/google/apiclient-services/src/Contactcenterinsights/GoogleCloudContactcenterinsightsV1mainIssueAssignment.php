<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainIssueAssignment extends \Google\Model
{
  
  public $displayName;
  
  public $issue;
  
  public $score;

  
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
  public function setScore($score)
  {
    $this->score = $score;
  }
  public function getScore()
  {
    return $this->score;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainIssueAssignment::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainIssueAssignment');
