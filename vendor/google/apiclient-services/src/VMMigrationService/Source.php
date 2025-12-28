<?php


namespace Google\Service\VMMigrationService;

class Source extends \Google\Model
{
  protected $awsType = AwsSourceDetails::class;
  protected $awsDataType = '';
  protected $azureType = AzureSourceDetails::class;
  protected $azureDataType = '';
  
  public $createTime;
  
  public $description;
  protected $encryptionType = Encryption::class;
  protected $encryptionDataType = '';
  
  public $labels;
  
  public $name;
  
  public $updateTime;
  protected $vmwareType = VmwareSourceDetails::class;
  protected $vmwareDataType = '';

  
  public function setAws(AwsSourceDetails $aws)
  {
    $this->aws = $aws;
  }
  
  public function getAws()
  {
    return $this->aws;
  }
  
  public function setAzure(AzureSourceDetails $azure)
  {
    $this->azure = $azure;
  }
  
  public function getAzure()
  {
    return $this->azure;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEncryption(Encryption $encryption)
  {
    $this->encryption = $encryption;
  }
  
  public function getEncryption()
  {
    return $this->encryption;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setVmware(VmwareSourceDetails $vmware)
  {
    $this->vmware = $vmware;
  }
  
  public function getVmware()
  {
    return $this->vmware;
  }
}


class_alias(Source::class, 'Google_Service_VMMigrationService_Source');
