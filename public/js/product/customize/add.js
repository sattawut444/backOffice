let planArray = []; // ตัวแปรสำหรับเก็บข้อมูลผลลัพธ์

document.addEventListener("DOMContentLoaded", () => {
    const addButton = document.getElementById("addAttribute");
    const List = document.getElementById("attributesList");
    const probabilityListContainer = document.getElementById("probabilityListContainer");
    let selectArray = [];

    // ฟังก์ชันสร้าง JSON และแสดงความน่าจะเป็น
    const generateJSONAndShowProbability = () => {
        const data = {};
        const items = List.querySelectorAll(".list-group-item");

        probabilityListContainer.innerHTML = ""; // ล้างค่าก่อน

        const allValues = [];

        let validAttributeFound = false;
        items.forEach((item) => {
            const name = item.querySelector(".attribute-name").value.trim();
            const value = item.querySelector(".attribute-value").value.trim();
            if (name && value) {
                validAttributeFound = true;
                const valuesArray = value
                    .split("|")
                    .map((v) => v.trim())
                    .filter((v) => v);
                if (valuesArray.length > 0) {
                    data[name] = valuesArray;
                    allValues.push(valuesArray);
                }
            }
        });

        const promotion_selection_container = document.getElementById("promotion-selection-container");
        if (validAttributeFound) {
            promotion_selection_container.style.display = "block"; 
        } else {
            promotion_selection_container.style.display = "none";
        }

        if (allValues.length > 0) {
            const permutations = generatePermutations(allValues);

            // สร้างรายการและบันทึกค่าลงใน planArray
            const listDiv = document.createElement("div");
            listDiv.classList.add("mt-4");

            const list = document.createElement("ul");
            list.classList.add("list-group");

            planArray = []; // รีเซ็ต planArray ทุกครั้งที่อัปเดต

            permutations.forEach((combination, index) => {
                const listItem = document.createElement("li");
                listItem.classList.add("list-group-item", "d-flex", "align-items-start", "justify-content-between");

                // แสดงชุดความน่าจะเป็น
                const combinationText = document.createElement("span");
                combinationText.textContent = combination.join(" | ");
                combinationText.classList.add("flex-grow-1", "me-3");
                listItem.appendChild(combinationText);

                // สร้าง Div สำหรับช่องกรอกราคา
                const priceContainer = document.createElement("div");
                priceContainer.classList.add("d-flex", "gap-3");

                // กำหนดชื่อ (name) สำหรับ input แต่ละอัน
                const namePrefix = `combination_${index}`;

                // ช่องกรอกประเภทโปรโมชั่น
                const promotionTypeContainer = document.createElement("div");
                promotionTypeContainer.classList.add("d-flex", "flex-column", "align-items-start");

                const promotionTypeLabel = document.createElement("label");
                promotionTypeLabel.textContent = "ประเภทโปรโมชั่น:";

                const promotionTypeSelect = document.createElement("select");;
                promotionTypeSelect.classList.add("form-control");
                promotionTypeSelect.placeholder = "ประเภทโปรโมชั่น";
                promotionTypeSelect.value = "none";
                promotionTypeSelect.disabled = document.getElementById('promotion_type').value === "buy1get1" ? true : false;
                promotionTypeSelect.name = `${namePrefix}_promotion_type`;

                const promotionTypeOption1 = document.createElement("option");
                promotionTypeOption1.value = "none"
                promotionTypeOption1.textContent = "ไม่มีโปรโมชั่น"
                 const promotionTypeOption2 = document.createElement("option");
                promotionTypeOption2.value = "buy1get1"
                promotionTypeOption2.textContent = "ซื้อ 1 แถม 1"

                promotionTypeContainer.appendChild(promotionTypeLabel);
                promotionTypeContainer.appendChild(promotionTypeSelect);
                promotionTypeSelect.appendChild(promotionTypeOption1);
                promotionTypeSelect.appendChild(promotionTypeOption2);

                // ช่องกรอกราคาปกติ (เยน)
                const regularPriceContainer = document.createElement("div");
                regularPriceContainer.classList.add("d-flex", "flex-column", "align-items-start");

                const regularPriceLabel = document.createElement("label");
                regularPriceLabel.textContent = "ราคาเยน:";

                const regularPriceInput = document.createElement("input");
                regularPriceInput.type = "number";
                regularPriceInput.step = "any";
                regularPriceInput.classList.add("form-control");
                regularPriceInput.placeholder = "ราคาเยน";
                regularPriceInput.value = 0;
                regularPriceInput.name = `${namePrefix}_yen`;

                regularPriceContainer.appendChild(regularPriceLabel);
                regularPriceContainer.appendChild(regularPriceInput);

                // ช่องกรอกราคาปก (ราคาปกติ)
                const normalPriceContainer = document.createElement("div");
                normalPriceContainer.classList.add("d-flex", "flex-column", "align-items-start");

                const normalPriceLabel = document.createElement("label");
                normalPriceLabel.textContent = "ราคาปกติ:";
                const normalPriceInput = document.createElement("input");
                normalPriceInput.type = "number";
                normalPriceInput.step = "any";
                normalPriceInput.classList.add("form-control");
                normalPriceInput.placeholder = "ราคาปกติ";
                normalPriceInput.value = 0;
                normalPriceInput.disabled = true;
                normalPriceInput.name = `${namePrefix}_normal`;

                normalPriceContainer.appendChild(normalPriceLabel);
                normalPriceContainer.appendChild(normalPriceInput);

                // ช่องกรอกราคาพิเศษ (โปรโมชัน)
                const promoPriceContainer = document.createElement("div");
                promoPriceContainer.classList.add("d-flex", "flex-column", "align-items-start");

                const promoPriceLabel = document.createElement("label");
                promoPriceLabel.textContent = "ราคาโปร:";

                const promoPriceInput = document.createElement("input");
                promoPriceInput.type = "number";
                promoPriceInput.step = "any";
                promoPriceInput.classList.add("form-control");
                promoPriceInput.placeholder = "ราคาโปร";
                promoPriceInput.value = 0;
                promoPriceInput.name = `${namePrefix}_promo`;

                promoPriceContainer.appendChild(promoPriceLabel);
                promoPriceContainer.appendChild(promoPriceInput);


                 // ช่องกรอกราคาพิเศษ (Flashsale)
                 const flashsalePriceContainer = document.createElement("div");
                 flashsalePriceContainer.classList.add("d-flex", "flex-column", "align-items-start");
 
                 const flashsalePriceLabel = document.createElement("label");
                 flashsalePriceLabel.textContent = "ราคา Flashsale:";
 
                 const flashsalePriceInput = document.createElement("input");
                 flashsalePriceInput.type = "number";
                 flashsalePriceInput.step = "any";
                 flashsalePriceInput.classList.add("form-control");
                 flashsalePriceInput.placeholder = "ราคา Flashsale";
                 flashsalePriceInput.value = 0;
                 flashsalePriceInput.name = `${namePrefix}_flashsale`;
                 flashsalePriceInput.classList.add("input-flashsale");;

                 const startDateInput = document.getElementById('promotion_start_date');
                 const startTimeInput = document.getElementById('promotion_start_time');
                 const endDateInput = document.getElementById('promotion_end_date');
                 const endTimeInput = document.getElementById('promotion_end_time');
                 if (startDateInput.value && startTimeInput.value && endDateInput.value && endTimeInput.value) {
                    flashsalePriceInput.disabled = false;
                } else{
                    flashsalePriceInput.disabled = true;
                }
 
                 flashsalePriceContainer.appendChild(flashsalePriceLabel);
                 flashsalePriceContainer.appendChild(flashsalePriceInput);

                // เพิ่ม event listeners เพื่ออัปเดตค่าใน planArray
                // regularPriceInput.addEventListener("input", () => {
                //     planArray[index].yen = parseFloat(regularPriceInput.value) || 0;
                // });
                regularPriceInput.addEventListener("input", () => {
                    const regularValue = parseFloat(regularPriceInput.value) || 0;
                    planArray[index].yen = regularValue;
                
                    const calculatedNormal = parseFloat((regularValue * rate_yen).toFixed(2));
                    normalPriceInput.value = calculatedNormal;
                    planArray[index].normal = calculatedNormal;
                });                

                normalPriceInput.addEventListener("input", () => {
                    planArray[index].normal = parseFloat(normalPriceInput.value) || 0;
                });

                promoPriceInput.addEventListener("input", () => {
                    planArray[index].promo = parseFloat(promoPriceInput.value) || 0;
                });

                flashsalePriceInput.addEventListener("input", () => {
                    planArray[index].flashsale = parseFloat(flashsalePriceInput.value) || 0;
                });

                document.getElementById('promotion_type').addEventListener('change', function(event) {
                    const promotionTypeSelects = document.querySelectorAll('#probabilityListContainer select');
                    promotionTypeSelects.forEach(function(select) {
                        select.value = event.target.value === "buy1get1" ? 'none':select.value; 
                        select.disabled = event.target.value === "buy1get1"? true : false;
                    });
                    if(event.target.value === "buy1get1"){
                        planArray[index].promotion_type = "none"
                    }
                });
                promotionTypeSelect.addEventListener("change", () => {
                    planArray[index].promotion_type = promotionTypeSelect.value || "none"; // Default to "none" if no value selected
                });

                // เพิ่ม container ลงใน priceContainer
                priceContainer.appendChild(regularPriceContainer);
                priceContainer.appendChild(normalPriceContainer);
                priceContainer.appendChild(promoPriceContainer);
                priceContainer.appendChild(flashsalePriceContainer);
                priceContainer.appendChild(promotionTypeContainer);

                listItem.appendChild(priceContainer);
                list.appendChild(listItem);

                // สร้าง Object สำหรับเก็บข้อมูล
                const combinationObject = {};
                var lista = [];
                combination.forEach((value, attrIndex) => {
                    const attributeName = Object.keys(data)[attrIndex];
                    combinationObject[attributeName] = value;

                });
                // เพิ่มราคาปกติ, ราคาปก และราคาพิเศษลงใน Object
                // combinationObject.yen = parseFloat(regularPriceInput.value) || 0;
                // combinationObject.normal = parseFloat(normalPriceInput.value) || 0;
                // combinationObject.promo = parseFloat(promoPriceInput.value) || 0;
                planArray.push({
                    name: combination.map((value) => value).join(" | "), // Create a name from the combination values
                    list: combinationObject, // Attribute combination object
                    yen: parseFloat(regularPriceInput.value) || 0, // Regular price in yen
                    normal: parseFloat(normalPriceInput.value) || 0, // Normal price
                    promo: parseFloat(promoPriceInput.value) || 0, // Promotional price
                    flashsale: parseFloat(flashsalePriceInput.value) || 0, // Flashsale price
                    promotion_type: promotionTypeSelect.value || "none", // Promotion Type Selection
                });
            });

            listDiv.appendChild(list);
            probabilityListContainer.appendChild(listDiv);
        }







        // console.log("Updated Plan Array:", planArray);
    };

    // ฟังก์ชันคำนวณ Permutations
    const generatePermutations = (arrays) => {
        if (arrays.length === 0) return [[]];
        const firstArray = arrays[0];
        const restArrays = generatePermutations(arrays.slice(1));
        const result = [];
        firstArray.forEach((value) => {
            restArrays.forEach((rest) => {
                result.push([value, ...rest]);
            });
        });
        return result;
    };

    // ฟังก์ชันเพิ่ม Attribute ใหม่
    addButton.addEventListener("click", () => {
        const listItem = document.createElement("li");
        listItem.classList.add("list-group-item", "mb-2");

        listItem.innerHTML = `
            <div class="form-group mb-3">
                <label for="attribute_name">ชื่อ Select:</label>
                <input type="text" class="form-control attribute-name" placeholder="e.g. length or weight" required>
            </div>
            <div class="form-group mb-3">
                <label for="attribute_value">ค่า Select:</label>
                <textarea class="form-control attribute-value" placeholder="Enter values (use '|' to separate)" rows="2" required></textarea>
            </div>
            <div class="d-flex justify-content-end">
                <button type="button" class="btn btn-danger btn-sm remove-attribute">ลบ</button>
            </div>
        `;
        List.appendChild(listItem);

        listItem.querySelector(".remove-attribute").addEventListener("click", () => {
            listItem.remove();
            generateJSONAndShowProbability();
        });

        listItem.querySelector(".attribute-name").addEventListener("input", generateJSONAndShowProbability);
        listItem.querySelector(".attribute-value").addEventListener("input", generateJSONAndShowProbability);
    });
});
