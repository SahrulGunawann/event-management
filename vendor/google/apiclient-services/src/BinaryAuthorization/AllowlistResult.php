<?php


namespace Google\Service\BinaryAuthorization;

class AllowlistResult extends \Google\Model
{
  
  public $matchedPattern;

  
  public function setMatchedPattern($matchedPattern)
  {
    $this->matchedPattern = $matchedPattern;
  }
  
  public function getMatchedPattern()
  {
    return $this->matchedPattern;
  }
}


class_alias(AllowlistResult::class, 'Google_Service_BinaryAuthorization_AllowlistResult');
