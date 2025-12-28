<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2Table extends \Google\Collection
{
  protected $collection_key = 'rows';
  protected $headersType = GooglePrivacyDlpV2FieldId::class;
  protected $headersDataType = 'array';
  protected $rowsType = GooglePrivacyDlpV2Row::class;
  protected $rowsDataType = 'array';

  
  public function setHeaders($headers)
  {
    $this->headers = $headers;
  }
  
  public function getHeaders()
  {
    return $this->headers;
  }
  
  public function setRows($rows)
  {
    $this->rows = $rows;
  }
  
  public function getRows()
  {
    return $this->rows;
  }
}


class_alias(GooglePrivacyDlpV2Table::class, 'Google_Service_DLP_GooglePrivacyDlpV2Table');
