<?php


namespace Google\Service\BinaryAuthorization;

class CheckSet extends \Google\Collection
{
  protected $collection_key = 'checks';
  protected $checksType = Check::class;
  protected $checksDataType = 'array';
  
  public $displayName;
  protected $imageAllowlistType = ImageAllowlist::class;
  protected $imageAllowlistDataType = '';
  protected $scopeType = Scope::class;
  protected $scopeDataType = '';

  
  public function setChecks($checks)
  {
    $this->checks = $checks;
  }
  
  public function getChecks()
  {
    return $this->checks;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setImageAllowlist(ImageAllowlist $imageAllowlist)
  {
    $this->imageAllowlist = $imageAllowlist;
  }
  
  public function getImageAllowlist()
  {
    return $this->imageAllowlist;
  }
  
  public function setScope(Scope $scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
}


class_alias(CheckSet::class, 'Google_Service_BinaryAuthorization_CheckSet');
