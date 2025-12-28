<?php


namespace Google\Service\ShoppingContent;

class AccountImageImprovementsSettings extends \Google\Model
{
  
  public $allowAutomaticImageImprovements;

  
  public function setAllowAutomaticImageImprovements($allowAutomaticImageImprovements)
  {
    $this->allowAutomaticImageImprovements = $allowAutomaticImageImprovements;
  }
  
  public function getAllowAutomaticImageImprovements()
  {
    return $this->allowAutomaticImageImprovements;
  }
}


class_alias(AccountImageImprovementsSettings::class, 'Google_Service_ShoppingContent_AccountImageImprovementsSettings');
