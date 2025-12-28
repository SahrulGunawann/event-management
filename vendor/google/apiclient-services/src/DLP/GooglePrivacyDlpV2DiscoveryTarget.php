<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DiscoveryTarget extends \Google\Model
{
  protected $bigQueryTargetType = GooglePrivacyDlpV2BigQueryDiscoveryTarget::class;
  protected $bigQueryTargetDataType = '';
  protected $cloudSqlTargetType = GooglePrivacyDlpV2CloudSqlDiscoveryTarget::class;
  protected $cloudSqlTargetDataType = '';
  protected $cloudStorageTargetType = GooglePrivacyDlpV2CloudStorageDiscoveryTarget::class;
  protected $cloudStorageTargetDataType = '';
  protected $otherCloudTargetType = GooglePrivacyDlpV2OtherCloudDiscoveryTarget::class;
  protected $otherCloudTargetDataType = '';
  protected $secretsTargetType = GooglePrivacyDlpV2SecretsDiscoveryTarget::class;
  protected $secretsTargetDataType = '';
  protected $vertexDatasetTargetType = GooglePrivacyDlpV2VertexDatasetDiscoveryTarget::class;
  protected $vertexDatasetTargetDataType = '';

  
  public function setBigQueryTarget(GooglePrivacyDlpV2BigQueryDiscoveryTarget $bigQueryTarget)
  {
    $this->bigQueryTarget = $bigQueryTarget;
  }
  
  public function getBigQueryTarget()
  {
    return $this->bigQueryTarget;
  }
  
  public function setCloudSqlTarget(GooglePrivacyDlpV2CloudSqlDiscoveryTarget $cloudSqlTarget)
  {
    $this->cloudSqlTarget = $cloudSqlTarget;
  }
  
  public function getCloudSqlTarget()
  {
    return $this->cloudSqlTarget;
  }
  
  public function setCloudStorageTarget(GooglePrivacyDlpV2CloudStorageDiscoveryTarget $cloudStorageTarget)
  {
    $this->cloudStorageTarget = $cloudStorageTarget;
  }
  
  public function getCloudStorageTarget()
  {
    return $this->cloudStorageTarget;
  }
  
  public function setOtherCloudTarget(GooglePrivacyDlpV2OtherCloudDiscoveryTarget $otherCloudTarget)
  {
    $this->otherCloudTarget = $otherCloudTarget;
  }
  
  public function getOtherCloudTarget()
  {
    return $this->otherCloudTarget;
  }
  
  public function setSecretsTarget(GooglePrivacyDlpV2SecretsDiscoveryTarget $secretsTarget)
  {
    $this->secretsTarget = $secretsTarget;
  }
  
  public function getSecretsTarget()
  {
    return $this->secretsTarget;
  }
  
  public function setVertexDatasetTarget(GooglePrivacyDlpV2VertexDatasetDiscoveryTarget $vertexDatasetTarget)
  {
    $this->vertexDatasetTarget = $vertexDatasetTarget;
  }
  
  public function getVertexDatasetTarget()
  {
    return $this->vertexDatasetTarget;
  }
}


class_alias(GooglePrivacyDlpV2DiscoveryTarget::class, 'Google_Service_DLP_GooglePrivacyDlpV2DiscoveryTarget');
