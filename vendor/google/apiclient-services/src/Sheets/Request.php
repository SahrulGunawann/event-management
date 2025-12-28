<?php


namespace Google\Service\Sheets;

class Request extends \Google\Model
{
  protected $addBandingType = AddBandingRequest::class;
  protected $addBandingDataType = '';
  protected $addChartType = AddChartRequest::class;
  protected $addChartDataType = '';
  protected $addConditionalFormatRuleType = AddConditionalFormatRuleRequest::class;
  protected $addConditionalFormatRuleDataType = '';
  protected $addDataSourceType = AddDataSourceRequest::class;
  protected $addDataSourceDataType = '';
  protected $addDimensionGroupType = AddDimensionGroupRequest::class;
  protected $addDimensionGroupDataType = '';
  protected $addFilterViewType = AddFilterViewRequest::class;
  protected $addFilterViewDataType = '';
  protected $addNamedRangeType = AddNamedRangeRequest::class;
  protected $addNamedRangeDataType = '';
  protected $addProtectedRangeType = AddProtectedRangeRequest::class;
  protected $addProtectedRangeDataType = '';
  protected $addSheetType = AddSheetRequest::class;
  protected $addSheetDataType = '';
  protected $addSlicerType = AddSlicerRequest::class;
  protected $addSlicerDataType = '';
  protected $addTableType = AddTableRequest::class;
  protected $addTableDataType = '';
  protected $appendCellsType = AppendCellsRequest::class;
  protected $appendCellsDataType = '';
  protected $appendDimensionType = AppendDimensionRequest::class;
  protected $appendDimensionDataType = '';
  protected $autoFillType = AutoFillRequest::class;
  protected $autoFillDataType = '';
  protected $autoResizeDimensionsType = AutoResizeDimensionsRequest::class;
  protected $autoResizeDimensionsDataType = '';
  protected $cancelDataSourceRefreshType = CancelDataSourceRefreshRequest::class;
  protected $cancelDataSourceRefreshDataType = '';
  protected $clearBasicFilterType = ClearBasicFilterRequest::class;
  protected $clearBasicFilterDataType = '';
  protected $copyPasteType = CopyPasteRequest::class;
  protected $copyPasteDataType = '';
  protected $createDeveloperMetadataType = CreateDeveloperMetadataRequest::class;
  protected $createDeveloperMetadataDataType = '';
  protected $cutPasteType = CutPasteRequest::class;
  protected $cutPasteDataType = '';
  protected $deleteBandingType = DeleteBandingRequest::class;
  protected $deleteBandingDataType = '';
  protected $deleteConditionalFormatRuleType = DeleteConditionalFormatRuleRequest::class;
  protected $deleteConditionalFormatRuleDataType = '';
  protected $deleteDataSourceType = DeleteDataSourceRequest::class;
  protected $deleteDataSourceDataType = '';
  protected $deleteDeveloperMetadataType = DeleteDeveloperMetadataRequest::class;
  protected $deleteDeveloperMetadataDataType = '';
  protected $deleteDimensionType = DeleteDimensionRequest::class;
  protected $deleteDimensionDataType = '';
  protected $deleteDimensionGroupType = DeleteDimensionGroupRequest::class;
  protected $deleteDimensionGroupDataType = '';
  protected $deleteDuplicatesType = DeleteDuplicatesRequest::class;
  protected $deleteDuplicatesDataType = '';
  protected $deleteEmbeddedObjectType = DeleteEmbeddedObjectRequest::class;
  protected $deleteEmbeddedObjectDataType = '';
  protected $deleteFilterViewType = DeleteFilterViewRequest::class;
  protected $deleteFilterViewDataType = '';
  protected $deleteNamedRangeType = DeleteNamedRangeRequest::class;
  protected $deleteNamedRangeDataType = '';
  protected $deleteProtectedRangeType = DeleteProtectedRangeRequest::class;
  protected $deleteProtectedRangeDataType = '';
  protected $deleteRangeType = DeleteRangeRequest::class;
  protected $deleteRangeDataType = '';
  protected $deleteSheetType = DeleteSheetRequest::class;
  protected $deleteSheetDataType = '';
  protected $deleteTableType = DeleteTableRequest::class;
  protected $deleteTableDataType = '';
  protected $duplicateFilterViewType = DuplicateFilterViewRequest::class;
  protected $duplicateFilterViewDataType = '';
  protected $duplicateSheetType = DuplicateSheetRequest::class;
  protected $duplicateSheetDataType = '';
  protected $findReplaceType = FindReplaceRequest::class;
  protected $findReplaceDataType = '';
  protected $insertDimensionType = InsertDimensionRequest::class;
  protected $insertDimensionDataType = '';
  protected $insertRangeType = InsertRangeRequest::class;
  protected $insertRangeDataType = '';
  protected $mergeCellsType = MergeCellsRequest::class;
  protected $mergeCellsDataType = '';
  protected $moveDimensionType = MoveDimensionRequest::class;
  protected $moveDimensionDataType = '';
  protected $pasteDataType = PasteDataRequest::class;
  protected $pasteDataDataType = '';
  protected $randomizeRangeType = RandomizeRangeRequest::class;
  protected $randomizeRangeDataType = '';
  protected $refreshDataSourceType = RefreshDataSourceRequest::class;
  protected $refreshDataSourceDataType = '';
  protected $repeatCellType = RepeatCellRequest::class;
  protected $repeatCellDataType = '';
  protected $setBasicFilterType = SetBasicFilterRequest::class;
  protected $setBasicFilterDataType = '';
  protected $setDataValidationType = SetDataValidationRequest::class;
  protected $setDataValidationDataType = '';
  protected $sortRangeType = SortRangeRequest::class;
  protected $sortRangeDataType = '';
  protected $textToColumnsType = TextToColumnsRequest::class;
  protected $textToColumnsDataType = '';
  protected $trimWhitespaceType = TrimWhitespaceRequest::class;
  protected $trimWhitespaceDataType = '';
  protected $unmergeCellsType = UnmergeCellsRequest::class;
  protected $unmergeCellsDataType = '';
  protected $updateBandingType = UpdateBandingRequest::class;
  protected $updateBandingDataType = '';
  protected $updateBordersType = UpdateBordersRequest::class;
  protected $updateBordersDataType = '';
  protected $updateCellsType = UpdateCellsRequest::class;
  protected $updateCellsDataType = '';
  protected $updateChartSpecType = UpdateChartSpecRequest::class;
  protected $updateChartSpecDataType = '';
  protected $updateConditionalFormatRuleType = UpdateConditionalFormatRuleRequest::class;
  protected $updateConditionalFormatRuleDataType = '';
  protected $updateDataSourceType = UpdateDataSourceRequest::class;
  protected $updateDataSourceDataType = '';
  protected $updateDeveloperMetadataType = UpdateDeveloperMetadataRequest::class;
  protected $updateDeveloperMetadataDataType = '';
  protected $updateDimensionGroupType = UpdateDimensionGroupRequest::class;
  protected $updateDimensionGroupDataType = '';
  protected $updateDimensionPropertiesType = UpdateDimensionPropertiesRequest::class;
  protected $updateDimensionPropertiesDataType = '';
  protected $updateEmbeddedObjectBorderType = UpdateEmbeddedObjectBorderRequest::class;
  protected $updateEmbeddedObjectBorderDataType = '';
  protected $updateEmbeddedObjectPositionType = UpdateEmbeddedObjectPositionRequest::class;
  protected $updateEmbeddedObjectPositionDataType = '';
  protected $updateFilterViewType = UpdateFilterViewRequest::class;
  protected $updateFilterViewDataType = '';
  protected $updateNamedRangeType = UpdateNamedRangeRequest::class;
  protected $updateNamedRangeDataType = '';
  protected $updateProtectedRangeType = UpdateProtectedRangeRequest::class;
  protected $updateProtectedRangeDataType = '';
  protected $updateSheetPropertiesType = UpdateSheetPropertiesRequest::class;
  protected $updateSheetPropertiesDataType = '';
  protected $updateSlicerSpecType = UpdateSlicerSpecRequest::class;
  protected $updateSlicerSpecDataType = '';
  protected $updateSpreadsheetPropertiesType = UpdateSpreadsheetPropertiesRequest::class;
  protected $updateSpreadsheetPropertiesDataType = '';
  protected $updateTableType = UpdateTableRequest::class;
  protected $updateTableDataType = '';

  
  public function setAddBanding(AddBandingRequest $addBanding)
  {
    $this->addBanding = $addBanding;
  }
  
  public function getAddBanding()
  {
    return $this->addBanding;
  }
  
  public function setAddChart(AddChartRequest $addChart)
  {
    $this->addChart = $addChart;
  }
  
  public function getAddChart()
  {
    return $this->addChart;
  }
  
  public function setAddConditionalFormatRule(AddConditionalFormatRuleRequest $addConditionalFormatRule)
  {
    $this->addConditionalFormatRule = $addConditionalFormatRule;
  }
  
  public function getAddConditionalFormatRule()
  {
    return $this->addConditionalFormatRule;
  }
  
  public function setAddDataSource(AddDataSourceRequest $addDataSource)
  {
    $this->addDataSource = $addDataSource;
  }
  
  public function getAddDataSource()
  {
    return $this->addDataSource;
  }
  
  public function setAddDimensionGroup(AddDimensionGroupRequest $addDimensionGroup)
  {
    $this->addDimensionGroup = $addDimensionGroup;
  }
  
  public function getAddDimensionGroup()
  {
    return $this->addDimensionGroup;
  }
  
  public function setAddFilterView(AddFilterViewRequest $addFilterView)
  {
    $this->addFilterView = $addFilterView;
  }
  
  public function getAddFilterView()
  {
    return $this->addFilterView;
  }
  
  public function setAddNamedRange(AddNamedRangeRequest $addNamedRange)
  {
    $this->addNamedRange = $addNamedRange;
  }
  
  public function getAddNamedRange()
  {
    return $this->addNamedRange;
  }
  
  public function setAddProtectedRange(AddProtectedRangeRequest $addProtectedRange)
  {
    $this->addProtectedRange = $addProtectedRange;
  }
  
  public function getAddProtectedRange()
  {
    return $this->addProtectedRange;
  }
  
  public function setAddSheet(AddSheetRequest $addSheet)
  {
    $this->addSheet = $addSheet;
  }
  
  public function getAddSheet()
  {
    return $this->addSheet;
  }
  
  public function setAddSlicer(AddSlicerRequest $addSlicer)
  {
    $this->addSlicer = $addSlicer;
  }
  
  public function getAddSlicer()
  {
    return $this->addSlicer;
  }
  
  public function setAddTable(AddTableRequest $addTable)
  {
    $this->addTable = $addTable;
  }
  
  public function getAddTable()
  {
    return $this->addTable;
  }
  
  public function setAppendCells(AppendCellsRequest $appendCells)
  {
    $this->appendCells = $appendCells;
  }
  
  public function getAppendCells()
  {
    return $this->appendCells;
  }
  
  public function setAppendDimension(AppendDimensionRequest $appendDimension)
  {
    $this->appendDimension = $appendDimension;
  }
  
  public function getAppendDimension()
  {
    return $this->appendDimension;
  }
  
  public function setAutoFill(AutoFillRequest $autoFill)
  {
    $this->autoFill = $autoFill;
  }
  
  public function getAutoFill()
  {
    return $this->autoFill;
  }
  
  public function setAutoResizeDimensions(AutoResizeDimensionsRequest $autoResizeDimensions)
  {
    $this->autoResizeDimensions = $autoResizeDimensions;
  }
  
  public function getAutoResizeDimensions()
  {
    return $this->autoResizeDimensions;
  }
  
  public function setCancelDataSourceRefresh(CancelDataSourceRefreshRequest $cancelDataSourceRefresh)
  {
    $this->cancelDataSourceRefresh = $cancelDataSourceRefresh;
  }
  
  public function getCancelDataSourceRefresh()
  {
    return $this->cancelDataSourceRefresh;
  }
  
  public function setClearBasicFilter(ClearBasicFilterRequest $clearBasicFilter)
  {
    $this->clearBasicFilter = $clearBasicFilter;
  }
  
  public function getClearBasicFilter()
  {
    return $this->clearBasicFilter;
  }
  
  public function setCopyPaste(CopyPasteRequest $copyPaste)
  {
    $this->copyPaste = $copyPaste;
  }
  
  public function getCopyPaste()
  {
    return $this->copyPaste;
  }
  
  public function setCreateDeveloperMetadata(CreateDeveloperMetadataRequest $createDeveloperMetadata)
  {
    $this->createDeveloperMetadata = $createDeveloperMetadata;
  }
  
  public function getCreateDeveloperMetadata()
  {
    return $this->createDeveloperMetadata;
  }
  
  public function setCutPaste(CutPasteRequest $cutPaste)
  {
    $this->cutPaste = $cutPaste;
  }
  
  public function getCutPaste()
  {
    return $this->cutPaste;
  }
  
  public function setDeleteBanding(DeleteBandingRequest $deleteBanding)
  {
    $this->deleteBanding = $deleteBanding;
  }
  
  public function getDeleteBanding()
  {
    return $this->deleteBanding;
  }
  
  public function setDeleteConditionalFormatRule(DeleteConditionalFormatRuleRequest $deleteConditionalFormatRule)
  {
    $this->deleteConditionalFormatRule = $deleteConditionalFormatRule;
  }
  
  public function getDeleteConditionalFormatRule()
  {
    return $this->deleteConditionalFormatRule;
  }
  
  public function setDeleteDataSource(DeleteDataSourceRequest $deleteDataSource)
  {
    $this->deleteDataSource = $deleteDataSource;
  }
  
  public function getDeleteDataSource()
  {
    return $this->deleteDataSource;
  }
  
  public function setDeleteDeveloperMetadata(DeleteDeveloperMetadataRequest $deleteDeveloperMetadata)
  {
    $this->deleteDeveloperMetadata = $deleteDeveloperMetadata;
  }
  
  public function getDeleteDeveloperMetadata()
  {
    return $this->deleteDeveloperMetadata;
  }
  
  public function setDeleteDimension(DeleteDimensionRequest $deleteDimension)
  {
    $this->deleteDimension = $deleteDimension;
  }
  
  public function getDeleteDimension()
  {
    return $this->deleteDimension;
  }
  
  public function setDeleteDimensionGroup(DeleteDimensionGroupRequest $deleteDimensionGroup)
  {
    $this->deleteDimensionGroup = $deleteDimensionGroup;
  }
  
  public function getDeleteDimensionGroup()
  {
    return $this->deleteDimensionGroup;
  }
  
  public function setDeleteDuplicates(DeleteDuplicatesRequest $deleteDuplicates)
  {
    $this->deleteDuplicates = $deleteDuplicates;
  }
  
  public function getDeleteDuplicates()
  {
    return $this->deleteDuplicates;
  }
  
  public function setDeleteEmbeddedObject(DeleteEmbeddedObjectRequest $deleteEmbeddedObject)
  {
    $this->deleteEmbeddedObject = $deleteEmbeddedObject;
  }
  
  public function getDeleteEmbeddedObject()
  {
    return $this->deleteEmbeddedObject;
  }
  
  public function setDeleteFilterView(DeleteFilterViewRequest $deleteFilterView)
  {
    $this->deleteFilterView = $deleteFilterView;
  }
  
  public function getDeleteFilterView()
  {
    return $this->deleteFilterView;
  }
  
  public function setDeleteNamedRange(DeleteNamedRangeRequest $deleteNamedRange)
  {
    $this->deleteNamedRange = $deleteNamedRange;
  }
  
  public function getDeleteNamedRange()
  {
    return $this->deleteNamedRange;
  }
  
  public function setDeleteProtectedRange(DeleteProtectedRangeRequest $deleteProtectedRange)
  {
    $this->deleteProtectedRange = $deleteProtectedRange;
  }
  
  public function getDeleteProtectedRange()
  {
    return $this->deleteProtectedRange;
  }
  
  public function setDeleteRange(DeleteRangeRequest $deleteRange)
  {
    $this->deleteRange = $deleteRange;
  }
  
  public function getDeleteRange()
  {
    return $this->deleteRange;
  }
  
  public function setDeleteSheet(DeleteSheetRequest $deleteSheet)
  {
    $this->deleteSheet = $deleteSheet;
  }
  
  public function getDeleteSheet()
  {
    return $this->deleteSheet;
  }
  
  public function setDeleteTable(DeleteTableRequest $deleteTable)
  {
    $this->deleteTable = $deleteTable;
  }
  
  public function getDeleteTable()
  {
    return $this->deleteTable;
  }
  
  public function setDuplicateFilterView(DuplicateFilterViewRequest $duplicateFilterView)
  {
    $this->duplicateFilterView = $duplicateFilterView;
  }
  
  public function getDuplicateFilterView()
  {
    return $this->duplicateFilterView;
  }
  
  public function setDuplicateSheet(DuplicateSheetRequest $duplicateSheet)
  {
    $this->duplicateSheet = $duplicateSheet;
  }
  
  public function getDuplicateSheet()
  {
    return $this->duplicateSheet;
  }
  
  public function setFindReplace(FindReplaceRequest $findReplace)
  {
    $this->findReplace = $findReplace;
  }
  
  public function getFindReplace()
  {
    return $this->findReplace;
  }
  
  public function setInsertDimension(InsertDimensionRequest $insertDimension)
  {
    $this->insertDimension = $insertDimension;
  }
  
  public function getInsertDimension()
  {
    return $this->insertDimension;
  }
  
  public function setInsertRange(InsertRangeRequest $insertRange)
  {
    $this->insertRange = $insertRange;
  }
  
  public function getInsertRange()
  {
    return $this->insertRange;
  }
  
  public function setMergeCells(MergeCellsRequest $mergeCells)
  {
    $this->mergeCells = $mergeCells;
  }
  
  public function getMergeCells()
  {
    return $this->mergeCells;
  }
  
  public function setMoveDimension(MoveDimensionRequest $moveDimension)
  {
    $this->moveDimension = $moveDimension;
  }
  
  public function getMoveDimension()
  {
    return $this->moveDimension;
  }
  
  public function setPasteData(PasteDataRequest $pasteData)
  {
    $this->pasteData = $pasteData;
  }
  
  public function getPasteData()
  {
    return $this->pasteData;
  }
  
  public function setRandomizeRange(RandomizeRangeRequest $randomizeRange)
  {
    $this->randomizeRange = $randomizeRange;
  }
  
  public function getRandomizeRange()
  {
    return $this->randomizeRange;
  }
  
  public function setRefreshDataSource(RefreshDataSourceRequest $refreshDataSource)
  {
    $this->refreshDataSource = $refreshDataSource;
  }
  
  public function getRefreshDataSource()
  {
    return $this->refreshDataSource;
  }
  
  public function setRepeatCell(RepeatCellRequest $repeatCell)
  {
    $this->repeatCell = $repeatCell;
  }
  
  public function getRepeatCell()
  {
    return $this->repeatCell;
  }
  
  public function setSetBasicFilter(SetBasicFilterRequest $setBasicFilter)
  {
    $this->setBasicFilter = $setBasicFilter;
  }
  
  public function getSetBasicFilter()
  {
    return $this->setBasicFilter;
  }
  
  public function setSetDataValidation(SetDataValidationRequest $setDataValidation)
  {
    $this->setDataValidation = $setDataValidation;
  }
  
  public function getSetDataValidation()
  {
    return $this->setDataValidation;
  }
  
  public function setSortRange(SortRangeRequest $sortRange)
  {
    $this->sortRange = $sortRange;
  }
  
  public function getSortRange()
  {
    return $this->sortRange;
  }
  
  public function setTextToColumns(TextToColumnsRequest $textToColumns)
  {
    $this->textToColumns = $textToColumns;
  }
  
  public function getTextToColumns()
  {
    return $this->textToColumns;
  }
  
  public function setTrimWhitespace(TrimWhitespaceRequest $trimWhitespace)
  {
    $this->trimWhitespace = $trimWhitespace;
  }
  
  public function getTrimWhitespace()
  {
    return $this->trimWhitespace;
  }
  
  public function setUnmergeCells(UnmergeCellsRequest $unmergeCells)
  {
    $this->unmergeCells = $unmergeCells;
  }
  
  public function getUnmergeCells()
  {
    return $this->unmergeCells;
  }
  
  public function setUpdateBanding(UpdateBandingRequest $updateBanding)
  {
    $this->updateBanding = $updateBanding;
  }
  
  public function getUpdateBanding()
  {
    return $this->updateBanding;
  }
  
  public function setUpdateBorders(UpdateBordersRequest $updateBorders)
  {
    $this->updateBorders = $updateBorders;
  }
  
  public function getUpdateBorders()
  {
    return $this->updateBorders;
  }
  
  public function setUpdateCells(UpdateCellsRequest $updateCells)
  {
    $this->updateCells = $updateCells;
  }
  
  public function getUpdateCells()
  {
    return $this->updateCells;
  }
  
  public function setUpdateChartSpec(UpdateChartSpecRequest $updateChartSpec)
  {
    $this->updateChartSpec = $updateChartSpec;
  }
  
  public function getUpdateChartSpec()
  {
    return $this->updateChartSpec;
  }
  
  public function setUpdateConditionalFormatRule(UpdateConditionalFormatRuleRequest $updateConditionalFormatRule)
  {
    $this->updateConditionalFormatRule = $updateConditionalFormatRule;
  }
  
  public function getUpdateConditionalFormatRule()
  {
    return $this->updateConditionalFormatRule;
  }
  
  public function setUpdateDataSource(UpdateDataSourceRequest $updateDataSource)
  {
    $this->updateDataSource = $updateDataSource;
  }
  
  public function getUpdateDataSource()
  {
    return $this->updateDataSource;
  }
  
  public function setUpdateDeveloperMetadata(UpdateDeveloperMetadataRequest $updateDeveloperMetadata)
  {
    $this->updateDeveloperMetadata = $updateDeveloperMetadata;
  }
  
  public function getUpdateDeveloperMetadata()
  {
    return $this->updateDeveloperMetadata;
  }
  
  public function setUpdateDimensionGroup(UpdateDimensionGroupRequest $updateDimensionGroup)
  {
    $this->updateDimensionGroup = $updateDimensionGroup;
  }
  
  public function getUpdateDimensionGroup()
  {
    return $this->updateDimensionGroup;
  }
  
  public function setUpdateDimensionProperties(UpdateDimensionPropertiesRequest $updateDimensionProperties)
  {
    $this->updateDimensionProperties = $updateDimensionProperties;
  }
  
  public function getUpdateDimensionProperties()
  {
    return $this->updateDimensionProperties;
  }
  
  public function setUpdateEmbeddedObjectBorder(UpdateEmbeddedObjectBorderRequest $updateEmbeddedObjectBorder)
  {
    $this->updateEmbeddedObjectBorder = $updateEmbeddedObjectBorder;
  }
  
  public function getUpdateEmbeddedObjectBorder()
  {
    return $this->updateEmbeddedObjectBorder;
  }
  
  public function setUpdateEmbeddedObjectPosition(UpdateEmbeddedObjectPositionRequest $updateEmbeddedObjectPosition)
  {
    $this->updateEmbeddedObjectPosition = $updateEmbeddedObjectPosition;
  }
  
  public function getUpdateEmbeddedObjectPosition()
  {
    return $this->updateEmbeddedObjectPosition;
  }
  
  public function setUpdateFilterView(UpdateFilterViewRequest $updateFilterView)
  {
    $this->updateFilterView = $updateFilterView;
  }
  
  public function getUpdateFilterView()
  {
    return $this->updateFilterView;
  }
  
  public function setUpdateNamedRange(UpdateNamedRangeRequest $updateNamedRange)
  {
    $this->updateNamedRange = $updateNamedRange;
  }
  
  public function getUpdateNamedRange()
  {
    return $this->updateNamedRange;
  }
  
  public function setUpdateProtectedRange(UpdateProtectedRangeRequest $updateProtectedRange)
  {
    $this->updateProtectedRange = $updateProtectedRange;
  }
  
  public function getUpdateProtectedRange()
  {
    return $this->updateProtectedRange;
  }
  
  public function setUpdateSheetProperties(UpdateSheetPropertiesRequest $updateSheetProperties)
  {
    $this->updateSheetProperties = $updateSheetProperties;
  }
  
  public function getUpdateSheetProperties()
  {
    return $this->updateSheetProperties;
  }
  
  public function setUpdateSlicerSpec(UpdateSlicerSpecRequest $updateSlicerSpec)
  {
    $this->updateSlicerSpec = $updateSlicerSpec;
  }
  
  public function getUpdateSlicerSpec()
  {
    return $this->updateSlicerSpec;
  }
  
  public function setUpdateSpreadsheetProperties(UpdateSpreadsheetPropertiesRequest $updateSpreadsheetProperties)
  {
    $this->updateSpreadsheetProperties = $updateSpreadsheetProperties;
  }
  
  public function getUpdateSpreadsheetProperties()
  {
    return $this->updateSpreadsheetProperties;
  }
  
  public function setUpdateTable(UpdateTableRequest $updateTable)
  {
    $this->updateTable = $updateTable;
  }
  
  public function getUpdateTable()
  {
    return $this->updateTable;
  }
}


class_alias(Request::class, 'Google_Service_Sheets_Request');
