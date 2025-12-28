<?php


namespace Google\Service\MigrationCenterAPI;

class CascadingRule extends \Google\Model
{
  protected $cascadeLogicalDbsType = CascadeLogicalDBsRule::class;
  protected $cascadeLogicalDbsDataType = '';

  
  public function setCascadeLogicalDbs(CascadeLogicalDBsRule $cascadeLogicalDbs)
  {
    $this->cascadeLogicalDbs = $cascadeLogicalDbs;
  }
  
  public function getCascadeLogicalDbs()
  {
    return $this->cascadeLogicalDbs;
  }
}


class_alias(CascadingRule::class, 'Google_Service_MigrationCenterAPI_CascadingRule');
