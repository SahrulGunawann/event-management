<?php


namespace Google\Service\Classroom;

class Form extends \Google\Model
{
  
  public $formUrl;
  
  public $responseUrl;
  
  public $thumbnailUrl;
  
  public $title;

  
  public function setFormUrl($formUrl)
  {
    $this->formUrl = $formUrl;
  }
  
  public function getFormUrl()
  {
    return $this->formUrl;
  }
  
  public function setResponseUrl($responseUrl)
  {
    $this->responseUrl = $responseUrl;
  }
  
  public function getResponseUrl()
  {
    return $this->responseUrl;
  }
  
  public function setThumbnailUrl($thumbnailUrl)
  {
    $this->thumbnailUrl = $thumbnailUrl;
  }
  
  public function getThumbnailUrl()
  {
    return $this->thumbnailUrl;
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


class_alias(Form::class, 'Google_Service_Classroom_Form');
