<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2FileClusterType extends \Google\Model
{
  
  public const CLUSTER_CLUSTER_UNSPECIFIED = 'CLUSTER_UNSPECIFIED';
  
  public const CLUSTER_CLUSTER_UNKNOWN = 'CLUSTER_UNKNOWN';
  
  public const CLUSTER_CLUSTER_TEXT = 'CLUSTER_TEXT';
  
  public const CLUSTER_CLUSTER_STRUCTURED_DATA = 'CLUSTER_STRUCTURED_DATA';
  
  public const CLUSTER_CLUSTER_SOURCE_CODE = 'CLUSTER_SOURCE_CODE';
  
  public const CLUSTER_CLUSTER_RICH_DOCUMENT = 'CLUSTER_RICH_DOCUMENT';
  
  public const CLUSTER_CLUSTER_IMAGE = 'CLUSTER_IMAGE';
  
  public const CLUSTER_CLUSTER_ARCHIVE = 'CLUSTER_ARCHIVE';
  
  public const CLUSTER_CLUSTER_MULTIMEDIA = 'CLUSTER_MULTIMEDIA';
  
  public const CLUSTER_CLUSTER_EXECUTABLE = 'CLUSTER_EXECUTABLE';
  
  public const CLUSTER_CLUSTER_AI_MODEL = 'CLUSTER_AI_MODEL';
  
  public $cluster;

  
  public function setCluster($cluster)
  {
    $this->cluster = $cluster;
  }
  
  public function getCluster()
  {
    return $this->cluster;
  }
}


class_alias(GooglePrivacyDlpV2FileClusterType::class, 'Google_Service_DLP_GooglePrivacyDlpV2FileClusterType');
