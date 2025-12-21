<?php


namespace Google\Service\Storagetransfer;

class ListTaskSpec extends \Google\Model
{
  protected $manifestType = Manifest::class;
  protected $manifestDataType = '';
  protected $objectPrefixesType = ObjectPrefixes::class;
  protected $objectPrefixesDataType = '';

  
  public function setManifest(Manifest $manifest)
  {
    $this->manifest = $manifest;
  }
  
  public function getManifest()
  {
    return $this->manifest;
  }
  
  public function setObjectPrefixes(ObjectPrefixes $objectPrefixes)
  {
    $this->objectPrefixes = $objectPrefixes;
  }
  
  public function getObjectPrefixes()
  {
    return $this->objectPrefixes;
  }
}


class_alias(ListTaskSpec::class, 'Google_Service_Storagetransfer_ListTaskSpec');
