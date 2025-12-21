<?php


namespace Google\Service\Sheets;

class Spreadsheet extends \Google\Collection
{
  protected $collection_key = 'sheets';
  protected $dataSourceSchedulesType = DataSourceRefreshSchedule::class;
  protected $dataSourceSchedulesDataType = 'array';
  protected $dataSourcesType = DataSource::class;
  protected $dataSourcesDataType = 'array';
  protected $developerMetadataType = DeveloperMetadata::class;
  protected $developerMetadataDataType = 'array';
  protected $namedRangesType = NamedRange::class;
  protected $namedRangesDataType = 'array';
  protected $propertiesType = SpreadsheetProperties::class;
  protected $propertiesDataType = '';
  protected $sheetsType = Sheet::class;
  protected $sheetsDataType = 'array';
  
  public $spreadsheetId;
  
  public $spreadsheetUrl;

  
  public function setDataSourceSchedules($dataSourceSchedules)
  {
    $this->dataSourceSchedules = $dataSourceSchedules;
  }
  
  public function getDataSourceSchedules()
  {
    return $this->dataSourceSchedules;
  }
  
  public function setDataSources($dataSources)
  {
    $this->dataSources = $dataSources;
  }
  
  public function getDataSources()
  {
    return $this->dataSources;
  }
  
  public function setDeveloperMetadata($developerMetadata)
  {
    $this->developerMetadata = $developerMetadata;
  }
  
  public function getDeveloperMetadata()
  {
    return $this->developerMetadata;
  }
  
  public function setNamedRanges($namedRanges)
  {
    $this->namedRanges = $namedRanges;
  }
  
  public function getNamedRanges()
  {
    return $this->namedRanges;
  }
  
  public function setProperties(SpreadsheetProperties $properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
  
  public function setSheets($sheets)
  {
    $this->sheets = $sheets;
  }
  
  public function getSheets()
  {
    return $this->sheets;
  }
  
  public function setSpreadsheetId($spreadsheetId)
  {
    $this->spreadsheetId = $spreadsheetId;
  }
  
  public function getSpreadsheetId()
  {
    return $this->spreadsheetId;
  }
  
  public function setSpreadsheetUrl($spreadsheetUrl)
  {
    $this->spreadsheetUrl = $spreadsheetUrl;
  }
  
  public function getSpreadsheetUrl()
  {
    return $this->spreadsheetUrl;
  }
}


class_alias(Spreadsheet::class, 'Google_Service_Sheets_Spreadsheet');
