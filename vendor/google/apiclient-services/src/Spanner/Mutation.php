<?php


namespace Google\Service\Spanner;

class Mutation extends \Google\Model
{
  protected $deleteType = Delete::class;
  protected $deleteDataType = '';
  protected $insertType = Write::class;
  protected $insertDataType = '';
  protected $insertOrUpdateType = Write::class;
  protected $insertOrUpdateDataType = '';
  protected $replaceType = Write::class;
  protected $replaceDataType = '';
  protected $updateType = Write::class;
  protected $updateDataType = '';

  
  public function setDelete(Delete $delete)
  {
    $this->delete = $delete;
  }
  
  public function getDelete()
  {
    return $this->delete;
  }
  
  public function setInsert(Write $insert)
  {
    $this->insert = $insert;
  }
  
  public function getInsert()
  {
    return $this->insert;
  }
  
  public function setInsertOrUpdate(Write $insertOrUpdate)
  {
    $this->insertOrUpdate = $insertOrUpdate;
  }
  
  public function getInsertOrUpdate()
  {
    return $this->insertOrUpdate;
  }
  
  public function setReplace(Write $replace)
  {
    $this->replace = $replace;
  }
  
  public function getReplace()
  {
    return $this->replace;
  }
  
  public function setUpdate(Write $update)
  {
    $this->update = $update;
  }
  
  public function getUpdate()
  {
    return $this->update;
  }
}


class_alias(Mutation::class, 'Google_Service_Spanner_Mutation');
