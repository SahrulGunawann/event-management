<?php


namespace Google\Service\Sheets;

class Sheet extends \Google\Collection
{
  protected $collection_key = 'tables';
  protected $bandedRangesType = BandedRange::class;
  protected $bandedRangesDataType = 'array';
  protected $basicFilterType = BasicFilter::class;
  protected $basicFilterDataType = '';
  protected $chartsType = EmbeddedChart::class;
  protected $chartsDataType = 'array';
  protected $columnGroupsType = DimensionGroup::class;
  protected $columnGroupsDataType = 'array';
  protected $conditionalFormatsType = ConditionalFormatRule::class;
  protected $conditionalFormatsDataType = 'array';
  protected $dataType = GridData::class;
  protected $dataDataType = 'array';
  protected $developerMetadataType = DeveloperMetadata::class;
  protected $developerMetadataDataType = 'array';
  protected $filterViewsType = FilterView::class;
  protected $filterViewsDataType = 'array';
  protected $mergesType = GridRange::class;
  protected $mergesDataType = 'array';
  protected $propertiesType = SheetProperties::class;
  protected $propertiesDataType = '';
  protected $protectedRangesType = ProtectedRange::class;
  protected $protectedRangesDataType = 'array';
  protected $rowGroupsType = DimensionGroup::class;
  protected $rowGroupsDataType = 'array';
  protected $slicersType = Slicer::class;
  protected $slicersDataType = 'array';
  protected $tablesType = Table::class;
  protected $tablesDataType = 'array';

  
  public function setBandedRanges($bandedRanges)
  {
    $this->bandedRanges = $bandedRanges;
  }
  
  public function getBandedRanges()
  {
    return $this->bandedRanges;
  }
  
  public function setBasicFilter(BasicFilter $basicFilter)
  {
    $this->basicFilter = $basicFilter;
  }
  
  public function getBasicFilter()
  {
    return $this->basicFilter;
  }
  
  public function setCharts($charts)
  {
    $this->charts = $charts;
  }
  
  public function getCharts()
  {
    return $this->charts;
  }
  
  public function setColumnGroups($columnGroups)
  {
    $this->columnGroups = $columnGroups;
  }
  
  public function getColumnGroups()
  {
    return $this->columnGroups;
  }
  
  public function setConditionalFormats($conditionalFormats)
  {
    $this->conditionalFormats = $conditionalFormats;
  }
  
  public function getConditionalFormats()
  {
    return $this->conditionalFormats;
  }
  
  public function setData($data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setDeveloperMetadata($developerMetadata)
  {
    $this->developerMetadata = $developerMetadata;
  }
  
  public function getDeveloperMetadata()
  {
    return $this->developerMetadata;
  }
  
  public function setFilterViews($filterViews)
  {
    $this->filterViews = $filterViews;
  }
  
  public function getFilterViews()
  {
    return $this->filterViews;
  }
  
  public function setMerges($merges)
  {
    $this->merges = $merges;
  }
  
  public function getMerges()
  {
    return $this->merges;
  }
  
  public function setProperties(SheetProperties $properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
  
  public function setProtectedRanges($protectedRanges)
  {
    $this->protectedRanges = $protectedRanges;
  }
  
  public function getProtectedRanges()
  {
    return $this->protectedRanges;
  }
  
  public function setRowGroups($rowGroups)
  {
    $this->rowGroups = $rowGroups;
  }
  
  public function getRowGroups()
  {
    return $this->rowGroups;
  }
  
  public function setSlicers($slicers)
  {
    $this->slicers = $slicers;
  }
  
  public function getSlicers()
  {
    return $this->slicers;
  }
  
  public function setTables($tables)
  {
    $this->tables = $tables;
  }
  
  public function getTables()
  {
    return $this->tables;
  }
}


class_alias(Sheet::class, 'Google_Service_Sheets_Sheet');
