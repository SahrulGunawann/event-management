<?php


namespace Google\Service\AndroidPublisher;

class GeneratedApksPerSigningKey extends \Google\Collection
{
  protected $collection_key = 'generatedStandaloneApks';
  
  public $certificateSha256Hash;
  protected $generatedAssetPackSlicesType = GeneratedAssetPackSlice::class;
  protected $generatedAssetPackSlicesDataType = 'array';
  protected $generatedRecoveryModulesType = GeneratedRecoveryApk::class;
  protected $generatedRecoveryModulesDataType = 'array';
  protected $generatedSplitApksType = GeneratedSplitApk::class;
  protected $generatedSplitApksDataType = 'array';
  protected $generatedStandaloneApksType = GeneratedStandaloneApk::class;
  protected $generatedStandaloneApksDataType = 'array';
  protected $generatedUniversalApkType = GeneratedUniversalApk::class;
  protected $generatedUniversalApkDataType = '';
  protected $targetingInfoType = TargetingInfo::class;
  protected $targetingInfoDataType = '';

  
  public function setCertificateSha256Hash($certificateSha256Hash)
  {
    $this->certificateSha256Hash = $certificateSha256Hash;
  }
  
  public function getCertificateSha256Hash()
  {
    return $this->certificateSha256Hash;
  }
  
  public function setGeneratedAssetPackSlices($generatedAssetPackSlices)
  {
    $this->generatedAssetPackSlices = $generatedAssetPackSlices;
  }
  
  public function getGeneratedAssetPackSlices()
  {
    return $this->generatedAssetPackSlices;
  }
  
  public function setGeneratedRecoveryModules($generatedRecoveryModules)
  {
    $this->generatedRecoveryModules = $generatedRecoveryModules;
  }
  
  public function getGeneratedRecoveryModules()
  {
    return $this->generatedRecoveryModules;
  }
  
  public function setGeneratedSplitApks($generatedSplitApks)
  {
    $this->generatedSplitApks = $generatedSplitApks;
  }
  
  public function getGeneratedSplitApks()
  {
    return $this->generatedSplitApks;
  }
  
  public function setGeneratedStandaloneApks($generatedStandaloneApks)
  {
    $this->generatedStandaloneApks = $generatedStandaloneApks;
  }
  
  public function getGeneratedStandaloneApks()
  {
    return $this->generatedStandaloneApks;
  }
  
  public function setGeneratedUniversalApk(GeneratedUniversalApk $generatedUniversalApk)
  {
    $this->generatedUniversalApk = $generatedUniversalApk;
  }
  
  public function getGeneratedUniversalApk()
  {
    return $this->generatedUniversalApk;
  }
  
  public function setTargetingInfo(TargetingInfo $targetingInfo)
  {
    $this->targetingInfo = $targetingInfo;
  }
  
  public function getTargetingInfo()
  {
    return $this->targetingInfo;
  }
}


class_alias(GeneratedApksPerSigningKey::class, 'Google_Service_AndroidPublisher_GeneratedApksPerSigningKey');
