<?php


namespace Google\Service\BigtableAdmin;

class ModifyColumnFamiliesRequest extends \Google\Collection
{
  protected $collection_key = 'modifications';
  
  public $ignoreWarnings;
  protected $modificationsType = Modification::class;
  protected $modificationsDataType = 'array';

  
  public function setIgnoreWarnings($ignoreWarnings)
  {
    $this->ignoreWarnings = $ignoreWarnings;
  }
  
  public function getIgnoreWarnings()
  {
    return $this->ignoreWarnings;
  }
  
  public function setModifications($modifications)
  {
    $this->modifications = $modifications;
  }
  
  public function getModifications()
  {
    return $this->modifications;
  }
}


class_alias(ModifyColumnFamiliesRequest::class, 'Google_Service_BigtableAdmin_ModifyColumnFamiliesRequest');
