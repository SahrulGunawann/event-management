<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PublisherModelDocumentation extends \Google\Model
{
  
  public $content;
  
  public $title;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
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


class_alias(GoogleCloudAiplatformV1PublisherModelDocumentation::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PublisherModelDocumentation');
