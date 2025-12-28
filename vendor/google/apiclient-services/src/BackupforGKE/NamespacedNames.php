<?php


namespace Google\Service\BackupforGKE;

class NamespacedNames extends \Google\Collection
{
  protected $collection_key = 'namespacedNames';
  protected $namespacedNamesType = NamespacedName::class;
  protected $namespacedNamesDataType = 'array';

  
  public function setNamespacedNames($namespacedNames)
  {
    $this->namespacedNames = $namespacedNames;
  }
  
  public function getNamespacedNames()
  {
    return $this->namespacedNames;
  }
}


class_alias(NamespacedNames::class, 'Google_Service_BackupforGKE_NamespacedNames');
