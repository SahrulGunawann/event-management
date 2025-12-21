<?php


namespace Google\Service\CloudComposer;

class CidrBlock extends \Google\Model
{
  
  public $cidrBlock;
  
  public $displayName;

  
  public function setCidrBlock($cidrBlock)
  {
    $this->cidrBlock = $cidrBlock;
  }
  
  public function getCidrBlock()
  {
    return $this->cidrBlock;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
}


class_alias(CidrBlock::class, 'Google_Service_CloudComposer_CidrBlock');
