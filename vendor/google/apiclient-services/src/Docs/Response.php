<?php


namespace Google\Service\Docs;

class Response extends \Google\Model
{
  protected $createFooterType = CreateFooterResponse::class;
  protected $createFooterDataType = '';
  protected $createFootnoteType = CreateFootnoteResponse::class;
  protected $createFootnoteDataType = '';
  protected $createHeaderType = CreateHeaderResponse::class;
  protected $createHeaderDataType = '';
  protected $createNamedRangeType = CreateNamedRangeResponse::class;
  protected $createNamedRangeDataType = '';
  protected $insertInlineImageType = InsertInlineImageResponse::class;
  protected $insertInlineImageDataType = '';
  protected $insertInlineSheetsChartType = InsertInlineSheetsChartResponse::class;
  protected $insertInlineSheetsChartDataType = '';
  protected $replaceAllTextType = ReplaceAllTextResponse::class;
  protected $replaceAllTextDataType = '';

  
  public function setCreateFooter(CreateFooterResponse $createFooter)
  {
    $this->createFooter = $createFooter;
  }
  
  public function getCreateFooter()
  {
    return $this->createFooter;
  }
  
  public function setCreateFootnote(CreateFootnoteResponse $createFootnote)
  {
    $this->createFootnote = $createFootnote;
  }
  
  public function getCreateFootnote()
  {
    return $this->createFootnote;
  }
  
  public function setCreateHeader(CreateHeaderResponse $createHeader)
  {
    $this->createHeader = $createHeader;
  }
  
  public function getCreateHeader()
  {
    return $this->createHeader;
  }
  
  public function setCreateNamedRange(CreateNamedRangeResponse $createNamedRange)
  {
    $this->createNamedRange = $createNamedRange;
  }
  
  public function getCreateNamedRange()
  {
    return $this->createNamedRange;
  }
  
  public function setInsertInlineImage(InsertInlineImageResponse $insertInlineImage)
  {
    $this->insertInlineImage = $insertInlineImage;
  }
  
  public function getInsertInlineImage()
  {
    return $this->insertInlineImage;
  }
  
  public function setInsertInlineSheetsChart(InsertInlineSheetsChartResponse $insertInlineSheetsChart)
  {
    $this->insertInlineSheetsChart = $insertInlineSheetsChart;
  }
  
  public function getInsertInlineSheetsChart()
  {
    return $this->insertInlineSheetsChart;
  }
  
  public function setReplaceAllText(ReplaceAllTextResponse $replaceAllText)
  {
    $this->replaceAllText = $replaceAllText;
  }
  
  public function getReplaceAllText()
  {
    return $this->replaceAllText;
  }
}


class_alias(Response::class, 'Google_Service_Docs_Response');
