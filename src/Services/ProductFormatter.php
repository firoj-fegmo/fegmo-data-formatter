<?php
namespace App\Services;

use App\Helpers\DataFormatterHelper;
use App\Repository\AttributesRepository;
use App\Repository\AttributeOptionsRepository;
use App\Repository\AttributeMappingsRepository;

class ProductFormatter
{
    CONST DEFAULT_COLUMNS = ['sku', 'family', 'enabled', 'categories', 'parent'];

    public function __construct(
        private DataFormatterHelper $dataFormatterHelper,
        private AttributesRepository $attributesRepository,
        private AttributeOptionsRepository $attributeOptionsRepository,
        private AttributeMappingsRepository $attributeMappingsRepository
    ) {

    }
    public function formatProductData(array $product, string $localeCode, string $channelCode, string $category): array
    {
        $data = [];
        $data = $this->addDefaultColumns($data);
        foreach($product as $attribute => $value)
        {
            $attributeCode = $this->attributeMappingsRepository->getMappedAttributeCode($attribute, $category);
            if(empty($attributeCode)) {
                continue;
            }
            $attributeData = $this->attributesRepository->findOneBy(['code' => $attributeCode]);
            if(empty($attributeData)) {
                continue;
            }
            
            if($attributeData->getLocalizable() != 0) {
                $attributeCode = $attributeCode . '-' . $localeCode;
            }

            if ($attributeData->getScopable() != 0) {
                $attributeCode = $attributeCode . '-' . $channelCode;
            }

            if($attributeData->getType() == 'pim_catalog_metric') {
                $attributeWithUnitCode = $attributeCode . '-' . 'unit';
                $data[$attributeWithUnitCode] = $attributeData->getDefaultMetricUnit();
            }
            
            $data[$attributeCode] = $this->getAttributeValue($attributeData, $value);
        }
        
        return $data;
    }

    public function addDefaultColumns(array $data) {
        foreach(self::DEFAULT_COLUMNS as $column) {
            $data[$column] = $data[$column] ?? '';
        }
        return $data;
    }

    public function getAttributeValue($attributeData, $value)
    {
        $attributeValue = $value;
        if (!empty($attributeData)) {
            switch ($attributeData->getType()) {
                case 'pim_catalog_simpleselect':
                        if(!is_null($value) || !empty($value)) {
                            $attributeValue = $this->attributeOptionsRepository->getSimpleSelectOptions($attributeData->getCode(), $value);
                        }
                    break;
                case 'pim_catalog_multiselect':
                        if(!is_null($value) || !empty($value)) {
                            $attributeValue = $this->attributeOptionsRepository->getMultiSelectOptions($attributeData->getCode(), $value);
                        }
                    break;
                case 'pim_catalog_metric':
                        if (is_string($value)) {
                            $attributeValue = str_replace(',', '.', $value);
                        } else {
                            $attributeValue = $value;
                        }
                    break;
                case 'pim_catalog_text':           
                case 'pim_catalog_number':           
                case 'pim_catalog_date':        
                case 'pim_catalog_textarea':             
                default:
                        $attributeValue = $value;
                    break;
            }
        }

        return $attributeValue;
    }
}