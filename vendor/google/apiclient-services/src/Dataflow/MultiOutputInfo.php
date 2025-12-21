<?php


namespace Google\Service\Dataflow;

class MultiOutputInfo extends \Google\Model
{
  
  public $tag;

  
  public function setTag($tag)
  {
    $this->tag = $tag;
  }
  
  public function getTag()
  {
    return $this->tag;
  }
}


class_alias(MultiOutputInfo::class, 'Google_Service_Dataflow_MultiOutputInfo');
