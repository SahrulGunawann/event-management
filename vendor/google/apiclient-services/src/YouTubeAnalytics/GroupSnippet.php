<?php


namespace Google\Service\YouTubeAnalytics;

class GroupSnippet extends \Google\Model
{
  
  public $publishedAt;
  
  public $title;

  
  public function setPublishedAt($publishedAt)
  {
    $this->publishedAt = $publishedAt;
  }
  
  public function getPublishedAt()
  {
    return $this->publishedAt;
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


class_alias(GroupSnippet::class, 'Google_Service_YouTubeAnalytics_GroupSnippet');
