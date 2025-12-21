<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2ContentItem extends \Google\Model
{
  protected $byteItemType = GooglePrivacyDlpV2ByteContentItem::class;
  protected $byteItemDataType = '';
  protected $tableType = GooglePrivacyDlpV2Table::class;
  protected $tableDataType = '';
  
  public $value;

  
  public function setByteItem(GooglePrivacyDlpV2ByteContentItem $byteItem)
  {
    $this->byteItem = $byteItem;
  }
  
  public function getByteItem()
  {
    return $this->byteItem;
  }
  
  public function setTable(GooglePrivacyDlpV2Table $table)
  {
    $this->table = $table;
  }
  
  public function getTable()
  {
    return $this->table;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GooglePrivacyDlpV2ContentItem::class, 'Google_Service_DLP_GooglePrivacyDlpV2ContentItem');
