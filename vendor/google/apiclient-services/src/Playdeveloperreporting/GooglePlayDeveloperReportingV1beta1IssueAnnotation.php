<?php


namespace Google\Service\Playdeveloperreporting;

class GooglePlayDeveloperReportingV1beta1IssueAnnotation extends \Google\Model
{
  
  public $body;
  
  public $category;
  
  public $title;

  
  public function setBody($body)
  {
    $this->body = $body;
  }
  
  public function getBody()
  {
    return $this->body;
  }
  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(GooglePlayDeveloperReportingV1beta1IssueAnnotation::class, 'Google_Service_Playdeveloperreporting_GooglePlayDeveloperReportingV1beta1IssueAnnotation');
