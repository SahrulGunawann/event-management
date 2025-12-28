<?php


namespace Google\Service\StorageBatchOperations;

class Bucket extends \Google\Model
{
  
  public $bucket;
  protected $manifestType = Manifest::class;
  protected $manifestDataType = '';
  protected $prefixListType = PrefixList::class;
  protected $prefixListDataType = '';

  
  public function setBucket($bucket)
  {
    $this->bucket = $bucket;
  }
  
  public function getBucket()
  {
    return $this->bucket;
  }
  
  public function setManifest(Manifest $manifest)
  {
    $this->manifest = $manifest;
  }
  
  public function getManifest()
  {
    return $this->manifest;
  }
  
  public function setPrefixList(PrefixList $prefixList)
  {
    $this->prefixList = $prefixList;
  }
  
  public function getPrefixList()
  {
    return $this->prefixList;
  }
}


class_alias(Bucket::class, 'Google_Service_StorageBatchOperations_Bucket');
