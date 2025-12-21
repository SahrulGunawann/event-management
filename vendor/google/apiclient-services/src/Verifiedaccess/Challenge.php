<?php


namespace Google\Service\Verifiedaccess;

class Challenge extends \Google\Model
{
  
  public $challenge;

  
  public function setChallenge($challenge)
  {
    $this->challenge = $challenge;
  }
  
  public function getChallenge()
  {
    return $this->challenge;
  }
}


class_alias(Challenge::class, 'Google_Service_Verifiedaccess_Challenge');
