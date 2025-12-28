<?php


namespace Google\Service\ShoppingContent;

class AccountImageImprovements extends \Google\Model
{
  protected $accountImageImprovementsSettingsType = AccountImageImprovementsSettings::class;
  protected $accountImageImprovementsSettingsDataType = '';
  
  public $effectiveAllowAutomaticImageImprovements;

  
  public function setAccountImageImprovementsSettings(AccountImageImprovementsSettings $accountImageImprovementsSettings)
  {
    $this->accountImageImprovementsSettings = $accountImageImprovementsSettings;
  }
  
  public function getAccountImageImprovementsSettings()
  {
    return $this->accountImageImprovementsSettings;
  }
  
  public function setEffectiveAllowAutomaticImageImprovements($effectiveAllowAutomaticImageImprovements)
  {
    $this->effectiveAllowAutomaticImageImprovements = $effectiveAllowAutomaticImageImprovements;
  }
  
  public function getEffectiveAllowAutomaticImageImprovements()
  {
    return $this->effectiveAllowAutomaticImageImprovements;
  }
}


class_alias(AccountImageImprovements::class, 'Google_Service_ShoppingContent_AccountImageImprovements');
