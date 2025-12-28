<?php


namespace Google\Service\Forms;

class PublishState extends \Google\Model
{
  
  public $isAcceptingResponses;
  
  public $isPublished;

  
  public function setIsAcceptingResponses($isAcceptingResponses)
  {
    $this->isAcceptingResponses = $isAcceptingResponses;
  }
  
  public function getIsAcceptingResponses()
  {
    return $this->isAcceptingResponses;
  }
  
  public function setIsPublished($isPublished)
  {
    $this->isPublished = $isPublished;
  }
  
  public function getIsPublished()
  {
    return $this->isPublished;
  }
}


class_alias(PublishState::class, 'Google_Service_Forms_PublishState');
