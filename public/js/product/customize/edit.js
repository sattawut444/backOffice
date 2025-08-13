let planArray = [];
var type_form = document.getElementById('type_form').value;

if(type_form === "20"){
document.addEventListener("DOMContentLoaded", () => {
    const addButton = document.getElementById("addAttribute");
    const List = document.getElementById("attributesList");
    const probabilityListContainer = document.getElementById("probabilityListContainer");

    let selectArray = [];  // Store attribute combinations and prices

    // Function to generate JSON and show probability
    const generateJSONAndShowProbability = () => {
        const data = {};
        const items = List.querySelectorAll(".list-group-item");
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
                data[name] = valuesArray;
                allValues.push(valuesArray);
            }
        });

        const promotion_selection_container = document.getElementById("promotion-selection-container");
        if (validAttributeFound) {
            promotion_selection_container.style.display = "flex";
        } else {
            promotion_selection_container.style.display = "none";
        }

        // Check if valid attributes exist
        probabilityListContainer.innerHTML = "";

        if (allValues.length > 0) {
            const permutations = generatePermutations(allValues);

            const listDiv = document.createElement("div");
            listDiv.classList.add("mt-4");

            const list = document.createElement("ul");
            list.classList.add("list-group");

            planArray = []; // Reset planArray every time
            console.log("Generated Permutations:", permutations);

            permutations.forEach((combination, index) => {
                const listItem = document.createElement("li");
                listItem.classList.add("list-group-item", "d-flex", "align-items-start", "justify-content-between");

                // Display combination text
                const combinationText = document.createElement("span");
                combinationText.textContent = combination.join(" | ");
                combinationText.classList.add("flex-grow-1", "me-3");
                listItem.appendChild(combinationText);

                const selected_plans = products_plans.filter((e) => e.name === combination.join(" | "));

                // Create price container
                const priceContainer = document.createElement("div");
                priceContainer.classList.add("d-flex", "gap-3");

                // Set prefix for input names
                const namePrefix = `combination_${index}`;

                // Regular Price input
                const regularPriceContainer = document.createElement("div");
                regularPriceContainer.classList.add("d-flex", "flex-column", "align-items-start");

                const regularPriceLabel = document.createElement("label");
                regularPriceLabel.textContent = "ราคาเยน:";

                const regularPriceInput = document.createElement("input");
                regularPriceInput.name = `${namePrefix}_yen`;
                regularPriceInput.type = "number";
                regularPriceInput.step = "any";
                regularPriceInput.classList.add("form-control");
                regularPriceInput.placeholder = "ราคาเยน";
                regularPriceInput.value = selected_plans.length > 0 ? selected_plans[0].original_amount : 0;
                regularPriceInput.setAttribute("onchange", `handleChangeValue(event, '${namePrefix}_yen', '${namePrefix}')`);

                regularPriceContainer.appendChild(regularPriceLabel);
                regularPriceContainer.appendChild(regularPriceInput);

                // Normal Price input
                const normalPriceContainer = document.createElement("div");
                normalPriceContainer.classList.add("d-flex", "flex-column", "align-items-start");

                const normalPriceLabel = document.createElement("label");
                normalPriceLabel.textContent = "ราคาปก:";

                const normalPriceInput = document.createElement("input");
                normalPriceInput.name = `${namePrefix}_normal`;
                normalPriceInput.type = "number";
                normalPriceInput.step = "any";
                normalPriceInput.classList.add("form-control");
                normalPriceInput.placeholder = "ราคาปก";
                normalPriceInput.disabled = true;
                normalPriceInput.value = selected_plans.length > 0 ? selected_plans[0].initial_price : 0;
                normalPriceInput.setAttribute("onchange", `handleChangeValue(event, '${namePrefix}_normal', '${namePrefix}')`);


                normalPriceContainer.appendChild(normalPriceLabel);
                normalPriceContainer.appendChild(normalPriceInput);

                // Promo Price input
                const promoPriceContainer = document.createElement("div");
                promoPriceContainer.classList.add("d-flex", "flex-column", "align-items-start");

                const promoPriceLabel = document.createElement("label");
                promoPriceLabel.textContent = "ราคาโปร:";

                const promoPriceInput = document.createElement("input");
                promoPriceInput.name = `${namePrefix}_promo`;
                promoPriceInput.type = "number";
                promoPriceInput.step = "any";
                promoPriceInput.classList.add("form-control");
                promoPriceInput.placeholder = "ราคาโปร";
                promoPriceInput.value = selected_plans.length > 0 ? selected_plans[0].price : 0;
                promoPriceInput.setAttribute("onchange", `handleChangeValue(event, '${namePrefix}_promo', '${namePrefix}')`);

                promoPriceContainer.appendChild(promoPriceLabel);
                promoPriceContainer.appendChild(promoPriceInput);

                // Flashsale Price input
                const flashsalePriceContainer = document.createElement("div");
                flashsalePriceContainer.classList.add("d-flex", "flex-column", "align-items-start");

                const flashsalePriceLabel = document.createElement("label");
                flashsalePriceLabel.textContent = "ราคา Flashsale:";

                const flashsalePriceInput = document.createElement("input");
                flashsalePriceInput.name = `${namePrefix}_flashsale`;
                flashsalePriceInput.type = "number";
                flashsalePriceInput.step = "any";
                flashsalePriceInput.classList.add("form-control");
                flashsalePriceInput.placeholder = "ราคา Flashsale";
                flashsalePriceInput.value = selected_plans.length > 0 ? selected_plans[0].flash_sale_price : 0;
                flashsalePriceInput.classList.add("input-flashsale");
                flashsalePriceInput.setAttribute("onchange", `handleChangeValue(event, '${namePrefix}_flashsale', '${namePrefix}')`);

                const startDateInput = document.getElementById('promotion_start_date');
                const startTimeInput = document.getElementById('promotion_start_time');
                const endDateInput = document.getElementById('promotion_end_date');
                const endTimeInput = document.getElementById('promotion_end_time');
                console.log(startDateInput.value)
                if (startDateInput.value && startTimeInput.value && endDateInput.value && endTimeInput.value) {
                    flashsalePriceInput.disabled = false;
                } else {
                    flashsalePriceInput.disabled = true;
                }

                flashsalePriceContainer.appendChild(flashsalePriceLabel);
                flashsalePriceContainer.appendChild(flashsalePriceInput);

                // Promotion Type input
                const promotionTypeContainer = document.createElement("div");
                promotionTypeContainer.classList.add("d-flex", "flex-column", "align-items-start");

                const promotionTypeLabel = document.createElement("label");
                promotionTypeLabel.textContent = "ประเภทโปรโมชั่น:";

                const promotionTypeSelect = document.createElement("select");
                promotionTypeSelect.name = `${namePrefix}_promotion_type`;
                promotionTypeSelect.classList.add("form-control");
                promotionTypeSelect.setAttribute("onchange", `handlePromotionTypeChange(event, '${namePrefix}')`);

                // Add options to the select
                const noneOption = document.createElement("option");
                noneOption.value = "none";
                noneOption.textContent = "ไม่มีโปรโมชั่น";
                noneOption.selected = selected_plans.length > 0 ? selected_plans[0].promotion_type === 'none' : true;

                const buy1get1Option = document.createElement("option");
                buy1get1Option.value = "buy1get1";
                buy1get1Option.textContent = "ซื้อ 1 แถม 1";
                buy1get1Option.selected = selected_plans.length > 0 ? selected_plans[0].promotion_type === 'buy1get1' : false;

                promotionTypeSelect.appendChild(noneOption);
                promotionTypeSelect.appendChild(buy1get1Option);

                // Check if main promotion type is buy1get1 and disable this select
                const mainPromotionType = document.getElementById('promotion_type');
                if (mainPromotionType && mainPromotionType.value === 'buy1get1') {
                    promotionTypeSelect.disabled = true;
                    promotionTypeSelect.value = 'none';
                }

                promotionTypeContainer.appendChild(promotionTypeLabel);
                promotionTypeContainer.appendChild(promotionTypeSelect);

                // Append to priceContainer
                priceContainer.appendChild(regularPriceContainer);
                priceContainer.appendChild(normalPriceContainer);
                priceContainer.appendChild(promoPriceContainer);
                priceContainer.appendChild(flashsalePriceContainer);
                priceContainer.appendChild(promotionTypeContainer);

                listItem.appendChild(priceContainer);
                list.appendChild(listItem);

                // Store combination object in planArray
                const combinationObject = {};
                combination.forEach((value, attrIndex) => {
                    const attributeName = Object.keys(data)[attrIndex];
                    combinationObject[attributeName] = value;
                });

                planArray.push({
                    namePrefix: namePrefix,
                    name: combination.join(" | "), // Create a name from the combination values
                    list: combinationObject, // Store the combination object
                    yen: parseFloat(regularPriceInput.value) || 0, // Regular price in yen
                    normal: parseFloat(normalPriceInput.value) || 0, // Normal price
                    promo: parseFloat(promoPriceInput.value) || 0, // Promotional price
                    flashsale: parseFloat(flashsalePriceInput.value) || 0, // Flashsale price
                    promotion_type: promotionTypeSelect.value, // Promotion type
                });

            });

            listDiv.appendChild(list);
            probabilityListContainer.appendChild(listDiv);
        }
    };

    // Function to calculate permutations (combinations)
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

    // Function to add a new attribute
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

        // Action when select flashsale date
        document.querySelectorAll('#promotion-selection-container').forEach(element => {
            element.addEventListener('input', generateJSONAndShowProbability);
        });

        // Add event listeners to all existing and new inputs for attribute names and values
        document.querySelectorAll('.attribute-name, .attribute-value').forEach(element => {
            element.addEventListener('input', generateJSONAndShowProbability);
        });

        document.querySelectorAll('.remove-attribute').forEach(button => {
            button.addEventListener('click', () => {
                const listItem = button.closest("li");
                listItem.remove();
                generateJSONAndShowProbability();
            });
        });

        // Add event listener for main promotion type change
        const mainPromotionType = document.getElementById('promotion_type');
        if (mainPromotionType) {
            mainPromotionType.addEventListener('change', function() {
                updatePlanPromotionTypes();
            });
        }

    // Initialize for existing attributes
    generateJSONAndShowProbability();
});
}

// Function to handle promotion type change
function handlePromotionTypeChange(event, namePrefix) {
    const planIndex = planArray.findIndex(plan => {
        return plan.namePrefix === namePrefix
    });
    if (planIndex !== -1) {
        planArray[planIndex].promotion_type = event.target.value;
    }
}

// Function to update all plan promotion types based on main promotion type
function updatePlanPromotionTypes() {
    const mainPromotionType = document.getElementById('promotion_type');
    if (!mainPromotionType) return;

    const isBuy1Get1 = mainPromotionType.value === 'buy1get1';

    // Update all plan promotion type dropdowns
    planArray.forEach(plan => {
        const promotionTypeSelect = document.querySelector(`[name="${plan.namePrefix}_promotion_type"]`);
        if (promotionTypeSelect) {
            if (isBuy1Get1) {
                promotionTypeSelect.disabled = true;
                promotionTypeSelect.value = 'none';
                plan.promotion_type = 'none';
            } else {
                promotionTypeSelect.disabled = false;
            }
        }
    });
}
