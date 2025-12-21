<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta2DocumentPage extends \Google\Collection
{
  protected $collection_key = 'visualElements';
  protected $blocksType = GoogleCloudDocumentaiV1beta2DocumentPageBlock::class;
  protected $blocksDataType = 'array';
  protected $detectedBarcodesType = GoogleCloudDocumentaiV1beta2DocumentPageDetectedBarcode::class;
  protected $detectedBarcodesDataType = 'array';
  protected $detectedLanguagesType = GoogleCloudDocumentaiV1beta2DocumentPageDetectedLanguage::class;
  protected $detectedLanguagesDataType = 'array';
  protected $dimensionType = GoogleCloudDocumentaiV1beta2DocumentPageDimension::class;
  protected $dimensionDataType = '';
  protected $formFieldsType = GoogleCloudDocumentaiV1beta2DocumentPageFormField::class;
  protected $formFieldsDataType = 'array';
  protected $imageType = GoogleCloudDocumentaiV1beta2DocumentPageImage::class;
  protected $imageDataType = '';
  protected $imageQualityScoresType = GoogleCloudDocumentaiV1beta2DocumentPageImageQualityScores::class;
  protected $imageQualityScoresDataType = '';
  protected $layoutType = GoogleCloudDocumentaiV1beta2DocumentPageLayout::class;
  protected $layoutDataType = '';
  protected $linesType = GoogleCloudDocumentaiV1beta2DocumentPageLine::class;
  protected $linesDataType = 'array';
  
  public $pageNumber;
  protected $paragraphsType = GoogleCloudDocumentaiV1beta2DocumentPageParagraph::class;
  protected $paragraphsDataType = 'array';
  protected $provenanceType = GoogleCloudDocumentaiV1beta2DocumentProvenance::class;
  protected $provenanceDataType = '';
  protected $symbolsType = GoogleCloudDocumentaiV1beta2DocumentPageSymbol::class;
  protected $symbolsDataType = 'array';
  protected $tablesType = GoogleCloudDocumentaiV1beta2DocumentPageTable::class;
  protected $tablesDataType = 'array';
  protected $tokensType = GoogleCloudDocumentaiV1beta2DocumentPageToken::class;
  protected $tokensDataType = 'array';
  protected $transformsType = GoogleCloudDocumentaiV1beta2DocumentPageMatrix::class;
  protected $transformsDataType = 'array';
  protected $visualElementsType = GoogleCloudDocumentaiV1beta2DocumentPageVisualElement::class;
  protected $visualElementsDataType = 'array';

  
  public function setBlocks($blocks)
  {
    $this->blocks = $blocks;
  }
  
  public function getBlocks()
  {
    return $this->blocks;
  }
  
  public function setDetectedBarcodes($detectedBarcodes)
  {
    $this->detectedBarcodes = $detectedBarcodes;
  }
  
  public function getDetectedBarcodes()
  {
    return $this->detectedBarcodes;
  }
  
  public function setDetectedLanguages($detectedLanguages)
  {
    $this->detectedLanguages = $detectedLanguages;
  }
  
  public function getDetectedLanguages()
  {
    return $this->detectedLanguages;
  }
  
  public function setDimension(GoogleCloudDocumentaiV1beta2DocumentPageDimension $dimension)
  {
    $this->dimension = $dimension;
  }
  
  public function getDimension()
  {
    return $this->dimension;
  }
  
  public function setFormFields($formFields)
  {
    $this->formFields = $formFields;
  }
  
  public function getFormFields()
  {
    return $this->formFields;
  }
  
  public function setImage(GoogleCloudDocumentaiV1beta2DocumentPageImage $image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
  
  public function setImageQualityScores(GoogleCloudDocumentaiV1beta2DocumentPageImageQualityScores $imageQualityScores)
  {
    $this->imageQualityScores = $imageQualityScores;
  }
  
  public function getImageQualityScores()
  {
    return $this->imageQualityScores;
  }
  
  public function setLayout(GoogleCloudDocumentaiV1beta2DocumentPageLayout $layout)
  {
    $this->layout = $layout;
  }
  
  public function getLayout()
  {
    return $this->layout;
  }
  
  public function setLines($lines)
  {
    $this->lines = $lines;
  }
  
  public function getLines()
  {
    return $this->lines;
  }
  
  public function setPageNumber($pageNumber)
  {
    $this->pageNumber = $pageNumber;
  }
  
  public function getPageNumber()
  {
    return $this->pageNumber;
  }
  
  public function setParagraphs($paragraphs)
  {
    $this->paragraphs = $paragraphs;
  }
  
  public function getParagraphs()
  {
    return $this->paragraphs;
  }
  
  public function setProvenance(GoogleCloudDocumentaiV1beta2DocumentProvenance $provenance)
  {
    $this->provenance = $provenance;
  }
  
  public function getProvenance()
  {
    return $this->provenance;
  }
  
  public function setSymbols($symbols)
  {
    $this->symbols = $symbols;
  }
  
  public function getSymbols()
  {
    return $this->symbols;
  }
  
  public function setTables($tables)
  {
    $this->tables = $tables;
  }
  
  public function getTables()
  {
    return $this->tables;
  }
  
  public function setTokens($tokens)
  {
    $this->tokens = $tokens;
  }
  
  public function getTokens()
  {
    return $this->tokens;
  }
  
  public function setTransforms($transforms)
  {
    $this->transforms = $transforms;
  }
  
  public function getTransforms()
  {
    return $this->transforms;
  }
  
  public function setVisualElements($visualElements)
  {
    $this->visualElements = $visualElements;
  }
  
  public function getVisualElements()
  {
    return $this->visualElements;
  }
}


class_alias(GoogleCloudDocumentaiV1beta2DocumentPage::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta2DocumentPage');
