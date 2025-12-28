<?php


namespace Google\Service\CloudSearch;

class UpdateBody extends \Google\Collection
{
  protected $collection_key = 'insertContents';
  protected $insertContentsType = InsertContent::class;
  protected $insertContentsDataType = 'array';
  
  public $type;

  
  public function setInsertContents($insertContents)
  {
    $this->insertContents = $insertContents;
  }
  
  public function getInsertContents()
  {
    return $this->insertContents;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(UpdateBody::class, 'Google_Service_CloudSearch_UpdateBody');
