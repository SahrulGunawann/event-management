<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ImportDocumentsRequest extends \Google\Model
{
  
  public const RECONCILIATION_MODE_RECONCILIATION_MODE_UNSPECIFIED = 'RECONCILIATION_MODE_UNSPECIFIED';
  
  public const RECONCILIATION_MODE_INCREMENTAL = 'INCREMENTAL';
  
  public const RECONCILIATION_MODE_FULL = 'FULL';
  protected $alloyDbSourceType = GoogleCloudDiscoveryengineV1AlloyDbSource::class;
  protected $alloyDbSourceDataType = '';
  
  public $autoGenerateIds;
  protected $bigquerySourceType = GoogleCloudDiscoveryengineV1BigQuerySource::class;
  protected $bigquerySourceDataType = '';
  protected $bigtableSourceType = GoogleCloudDiscoveryengineV1BigtableSource::class;
  protected $bigtableSourceDataType = '';
  protected $cloudSqlSourceType = GoogleCloudDiscoveryengineV1CloudSqlSource::class;
  protected $cloudSqlSourceDataType = '';
  protected $errorConfigType = GoogleCloudDiscoveryengineV1ImportErrorConfig::class;
  protected $errorConfigDataType = '';
  protected $fhirStoreSourceType = GoogleCloudDiscoveryengineV1FhirStoreSource::class;
  protected $fhirStoreSourceDataType = '';
  protected $firestoreSourceType = GoogleCloudDiscoveryengineV1FirestoreSource::class;
  protected $firestoreSourceDataType = '';
  
  public $forceRefreshContent;
  protected $gcsSourceType = GoogleCloudDiscoveryengineV1GcsSource::class;
  protected $gcsSourceDataType = '';
  
  public $idField;
  protected $inlineSourceType = GoogleCloudDiscoveryengineV1ImportDocumentsRequestInlineSource::class;
  protected $inlineSourceDataType = '';
  
  public $reconciliationMode;
  protected $spannerSourceType = GoogleCloudDiscoveryengineV1SpannerSource::class;
  protected $spannerSourceDataType = '';
  
  public $updateMask;

  
  public function setAlloyDbSource(GoogleCloudDiscoveryengineV1AlloyDbSource $alloyDbSource)
  {
    $this->alloyDbSource = $alloyDbSource;
  }
  
  public function getAlloyDbSource()
  {
    return $this->alloyDbSource;
  }
  
  public function setAutoGenerateIds($autoGenerateIds)
  {
    $this->autoGenerateIds = $autoGenerateIds;
  }
  
  public function getAutoGenerateIds()
  {
    return $this->autoGenerateIds;
  }
  
  public function setBigquerySource(GoogleCloudDiscoveryengineV1BigQuerySource $bigquerySource)
  {
    $this->bigquerySource = $bigquerySource;
  }
  
  public function getBigquerySource()
  {
    return $this->bigquerySource;
  }
  
  public function setBigtableSource(GoogleCloudDiscoveryengineV1BigtableSource $bigtableSource)
  {
    $this->bigtableSource = $bigtableSource;
  }
  
  public function getBigtableSource()
  {
    return $this->bigtableSource;
  }
  
  public function setCloudSqlSource(GoogleCloudDiscoveryengineV1CloudSqlSource $cloudSqlSource)
  {
    $this->cloudSqlSource = $cloudSqlSource;
  }
  
  public function getCloudSqlSource()
  {
    return $this->cloudSqlSource;
  }
  
  public function setErrorConfig(GoogleCloudDiscoveryengineV1ImportErrorConfig $errorConfig)
  {
    $this->errorConfig = $errorConfig;
  }
  
  public function getErrorConfig()
  {
    return $this->errorConfig;
  }
  
  public function setFhirStoreSource(GoogleCloudDiscoveryengineV1FhirStoreSource $fhirStoreSource)
  {
    $this->fhirStoreSource = $fhirStoreSource;
  }
  
  public function getFhirStoreSource()
  {
    return $this->fhirStoreSource;
  }
  
  public function setFirestoreSource(GoogleCloudDiscoveryengineV1FirestoreSource $firestoreSource)
  {
    $this->firestoreSource = $firestoreSource;
  }
  
  public function getFirestoreSource()
  {
    return $this->firestoreSource;
  }
  
  public function setForceRefreshContent($forceRefreshContent)
  {
    $this->forceRefreshContent = $forceRefreshContent;
  }
  
  public function getForceRefreshContent()
  {
    return $this->forceRefreshContent;
  }
  
  public function setGcsSource(GoogleCloudDiscoveryengineV1GcsSource $gcsSource)
  {
    $this->gcsSource = $gcsSource;
  }
  
  public function getGcsSource()
  {
    return $this->gcsSource;
  }
  
  public function setIdField($idField)
  {
    $this->idField = $idField;
  }
  
  public function getIdField()
  {
    return $this->idField;
  }
  
  public function setInlineSource(GoogleCloudDiscoveryengineV1ImportDocumentsRequestInlineSource $inlineSource)
  {
    $this->inlineSource = $inlineSource;
  }
  
  public function getInlineSource()
  {
    return $this->inlineSource;
  }
  
  public function setReconciliationMode($reconciliationMode)
  {
    $this->reconciliationMode = $reconciliationMode;
  }
  
  public function getReconciliationMode()
  {
    return $this->reconciliationMode;
  }
  
  public function setSpannerSource(GoogleCloudDiscoveryengineV1SpannerSource $spannerSource)
  {
    $this->spannerSource = $spannerSource;
  }
  
  public function getSpannerSource()
  {
    return $this->spannerSource;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(GoogleCloudDiscoveryengineV1ImportDocumentsRequest::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ImportDocumentsRequest');
