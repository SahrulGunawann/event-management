<?php


namespace Google\Service\AndroidManagement;

class PolicyEnforcementRule extends \Google\Model
{
  protected $blockActionType = BlockAction::class;
  protected $blockActionDataType = '';
  
  public $settingName;
  protected $wipeActionType = WipeAction::class;
  protected $wipeActionDataType = '';

  
  public function setBlockAction(BlockAction $blockAction)
  {
    $this->blockAction = $blockAction;
  }
  
  public function getBlockAction()
  {
    return $this->blockAction;
  }
  
  public function setSettingName($settingName)
  {
    $this->settingName = $settingName;
  }
  
  public function getSettingName()
  {
    return $this->settingName;
  }
  
  public function setWipeAction(WipeAction $wipeAction)
  {
    $this->wipeAction = $wipeAction;
  }
  
  public function getWipeAction()
  {
    return $this->wipeAction;
  }
}


class_alias(PolicyEnforcementRule::class, 'Google_Service_AndroidManagement_PolicyEnforcementRule');
