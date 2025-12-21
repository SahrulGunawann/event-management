<?php


namespace Google\Service\CloudIdentity;

class SignInBehavior extends \Google\Model
{
  
  public const REDIRECT_CONDITION_REDIRECT_CONDITION_UNSPECIFIED = 'REDIRECT_CONDITION_UNSPECIFIED';
  
  public const REDIRECT_CONDITION_NEVER = 'NEVER';
  
  public $redirectCondition;

  
  public function setRedirectCondition($redirectCondition)
  {
    $this->redirectCondition = $redirectCondition;
  }
  
  public function getRedirectCondition()
  {
    return $this->redirectCondition;
  }
}


class_alias(SignInBehavior::class, 'Google_Service_CloudIdentity_SignInBehavior');
