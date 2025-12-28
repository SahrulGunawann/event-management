<?php


namespace Google\Service\PostmasterTools;

class FeedbackLoop extends \Google\Model
{
  
  public $id;
  
  public $spamRatio;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  public function setSpamRatio($spamRatio)
  {
    $this->spamRatio = $spamRatio;
  }
  public function getSpamRatio()
  {
    return $this->spamRatio;
  }
}


class_alias(FeedbackLoop::class, 'Google_Service_PostmasterTools_FeedbackLoop');
