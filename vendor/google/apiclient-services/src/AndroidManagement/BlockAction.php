<?php


namespace Google\Service\AndroidManagement;

class BlockAction extends \Google\Model
{
  
  public const BLOCK_SCOPE_BLOCK_SCOPE_UNSPECIFIED = 'BLOCK_SCOPE_UNSPECIFIED';
  
  public const BLOCK_SCOPE_BLOCK_SCOPE_WORK_PROFILE = 'BLOCK_SCOPE_WORK_PROFILE';
  
  public const BLOCK_SCOPE_BLOCK_SCOPE_DEVICE = 'BLOCK_SCOPE_DEVICE';
  
  public $blockAfterDays;
  
  public $blockScope;

  
  public function setBlockAfterDays($blockAfterDays)
  {
    $this->blockAfterDays = $blockAfterDays;
  }
  
  public function getBlockAfterDays()
  {
    return $this->blockAfterDays;
  }
  
  public function setBlockScope($blockScope)
  {
    $this->blockScope = $blockScope;
  }
  
  public function getBlockScope()
  {
    return $this->blockScope;
  }
}


class_alias(BlockAction::class, 'Google_Service_AndroidManagement_BlockAction');
