<?php


namespace Google\Service\BackupforGKE;

class BackupConfigDetails extends \Google\Model
{
  
  public $allNamespaces;
  protected $encryptionKeyType = EncryptionKey::class;
  protected $encryptionKeyDataType = '';
  
  public $includeSecrets;
  
  public $includeVolumeData;
  protected $selectedApplicationsType = NamespacedNames::class;
  protected $selectedApplicationsDataType = '';
  protected $selectedNamespacesType = Namespaces::class;
  protected $selectedNamespacesDataType = '';

  
  public function setAllNamespaces($allNamespaces)
  {
    $this->allNamespaces = $allNamespaces;
  }
  
  public function getAllNamespaces()
  {
    return $this->allNamespaces;
  }
  
  public function setEncryptionKey(EncryptionKey $encryptionKey)
  {
    $this->encryptionKey = $encryptionKey;
  }
  
  public function getEncryptionKey()
  {
    return $this->encryptionKey;
  }
  
  public function setIncludeSecrets($includeSecrets)
  {
    $this->includeSecrets = $includeSecrets;
  }
  
  public function getIncludeSecrets()
  {
    return $this->includeSecrets;
  }
  
  public function setIncludeVolumeData($includeVolumeData)
  {
    $this->includeVolumeData = $includeVolumeData;
  }
  
  public function getIncludeVolumeData()
  {
    return $this->includeVolumeData;
  }
  
  public function setSelectedApplications(NamespacedNames $selectedApplications)
  {
    $this->selectedApplications = $selectedApplications;
  }
  
  public function getSelectedApplications()
  {
    return $this->selectedApplications;
  }
  
  public function setSelectedNamespaces(Namespaces $selectedNamespaces)
  {
    $this->selectedNamespaces = $selectedNamespaces;
  }
  
  public function getSelectedNamespaces()
  {
    return $this->selectedNamespaces;
  }
}


class_alias(BackupConfigDetails::class, 'Google_Service_BackupforGKE_BackupConfigDetails');
