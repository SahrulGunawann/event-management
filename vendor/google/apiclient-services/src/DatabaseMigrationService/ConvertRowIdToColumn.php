<?php


namespace Google\Service\DatabaseMigrationService;

class ConvertRowIdToColumn extends \Google\Model
{
  
  public $onlyIfNoPrimaryKey;

  
  public function setOnlyIfNoPrimaryKey($onlyIfNoPrimaryKey)
  {
    $this->onlyIfNoPrimaryKey = $onlyIfNoPrimaryKey;
  }
  
  public function getOnlyIfNoPrimaryKey()
  {
    return $this->onlyIfNoPrimaryKey;
  }
}


class_alias(ConvertRowIdToColumn::class, 'Google_Service_DatabaseMigrationService_ConvertRowIdToColumn');
