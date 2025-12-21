<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1beta1ViewSpec extends \Google\Model
{
  public $viewQuery;

  public function setViewQuery($viewQuery)
  {
    $this->viewQuery = $viewQuery;
  }
  public function getViewQuery()
  {
    return $this->viewQuery;
  }
}


class_alias(GoogleCloudDatacatalogV1beta1ViewSpec::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1beta1ViewSpec');
