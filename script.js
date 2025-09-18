document.addEventListener("DOMContentLoaded", function () {
    const searchForm = document.getElementById("searchForm");
    const resultDiv = document.getElementById("result");
    const editForm = document.getElementById("editForm");
    const addInfoForm = document.getElementById("addInfoForm");

    searchForm.addEventListener("submit", function (e) {
        e.preventDefault();
        const roomNumber = document.getElementById("room_number").value;

        fetch('search_room.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `room_number=${encodeURIComponent(roomNumber)}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const room = data.room;

                resultDiv.innerHTML = `
                    <p><strong>หมายเลขห้อง:</strong> ${room.room_number}</p>
                    <p><strong>ชื่อผู้อยู่:</strong> ${room.room_name}</p>
                    <p><strong>สถานะ:</strong> ${room.status_room}</p>
                    <button id="editButton">แก้ไขข้อมูล</button>
                    <button id="checkButton">ตรวจสอบข้อมูล</button>
                `;

                const editButton = document.getElementById("editButton");
                const checkButton = document.getElementById("checkButton");

                // ฟังชันก์แก้ไข
                editButton.addEventListener("click", function () {
                    editButton.style.display = 'none';
                    checkButton.style.display = 'none';
                    editForm.style.display = 'block';

                    document.getElementById("room_name").value = room.room_name || '';
                    document.getElementById("status_room").value = room.status_room || '';
                    document.getElementById("update_room_number").value = room.room_number;

                    const updateForm = document.getElementById("updateForm");

                    if (updateForm._listener) {
                        updateForm.removeEventListener("submit", updateForm._listener);
                    }

                    const listener = function(e) {
                        e.preventDefault();

                        const updatedRoomName = document.getElementById("room_name").value;
                        const updatedStatusRoom = document.getElementById("status_room").value;
                        const updateRoomNumber = document.getElementById("update_room_number").value;

                        fetch('update_room.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                            body: `room_number=${encodeURIComponent(updateRoomNumber)}&room_name=${encodeURIComponent(updatedRoomName)}&status_room=${encodeURIComponent(updatedStatusRoom)}`
                        })
                        .then(response => response.json())
                        .then(updateData => {
                            if (updateData.success) {
                                resultDiv.innerHTML = `<p style="color: green;">อัปเดตข้อมูลสำเร็จ!</p>`;
                                editForm.style.display = 'none';
                            } else {
                                resultDiv.innerHTML = `<p style="color: red;">${updateData.message}</p>`;
                            }
                        })
                        .catch(error => {
                            resultDiv.innerHTML = "<p style='color:red;'>เกิดข้อผิดพลาดในการอัปเดตข้อมูล</p>";
                            console.error(error);
                        });
                    };

                    updateForm._listener = listener;
                    updateForm.addEventListener("submit", listener);
                });

                // ฟังชันก์ตรวจสอบ
                checkButton.addEventListener("click", function () {
                    const updateRoomNumber = room.room_number;

                    fetch('check_room_info.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: `room_number=${encodeURIComponent(updateRoomNumber)}`
                    })
                    .then(response => response.json())
                    .then(infoData => {
                        resultDiv.innerHTML = ''; // ล้างข้อมูลก่อนหน้า

                        const statusMessage = document.createElement("p");
                        document.getElementById("add_room_number").value = updateRoomNumber;

                        if (infoData.success) {
                            statusMessage.innerHTML = `<span style="color: green;">✅ พบข้อมูลในระบบแล้ว</span>`;
                            addInfoForm.style.display = 'none';
                        
                            const existingInfoList = document.createElement("div");
                            const heading = document.createElement("p");
                            heading.innerHTML = "<strong>รายการที่มีในระบบ:</strong>";
                            existingInfoList.appendChild(heading);
                        
                            const ul = document.createElement("ul");
                        
                            const labels = {
                                claim_document: "ใบเคลม",
                                id_card_copy: "สำเนาบัตรประชาชน",
                                bank_book_copy: "หน้าสมุดบัญชี",
                                land_title_deed: "โฉนด",
                                damage_picture: "รูปภาพความเสียหาย",
                                quotation: "ใบเสนอราคา"
                            };
                        
                            let allDocumentsComplete = true;
                        
                            for (const key in labels) {
                                const li = document.createElement("li");
                                const isUploaded = infoData.data[key] == 1;
                        
                                if (!isUploaded) {
                                    allDocumentsComplete = false;
                                }
                        
                                li.innerHTML = isUploaded
                                    ? `✅ <span style="color: green;">${labels[key]}</span>`
                                    : `❌ <span style="color: red;">ยังไม่ได้แนบ ${labels[key]}</span>`;
                        
                                ul.appendChild(li);
                            }
                        
                            existingInfoList.appendChild(ul);
                            resultDiv.appendChild(statusMessage);
                            resultDiv.appendChild(existingInfoList);
                        
                            // ตรวจสถานะประกัน
                            const insuranceStatus = document.createElement("p");
                        
                            if (allDocumentsComplete && infoData.data.insurance_scan != 1) {
                                insuranceStatus.innerHTML = `<strong style="color: orange;">🕒 สถานะ: รอสแกนส่งประกัน</strong>`;
                        
                                const sendButton = document.createElement("button");
                                sendButton.textContent = "พร้อมส่งประกัน";
                                sendButton.id = "sendInsuranceButton";
                                resultDiv.appendChild(insuranceStatus);
                                resultDiv.appendChild(sendButton);
                        
                                sendButton.addEventListener("click", function () {
                                    // ส่งค่าไปยัง backend เพื่ออัปเดต insurance_scan = 1
                                    fetch('update_insurance_status.php', {
                                        method: 'POST',
                                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                                        body: `room_number=${encodeURIComponent(updateRoomNumber)}`
                                    })
                                    .then(response => response.json())
                                    .then(updateRes => {
                                        if (updateRes.success) {
                                            insuranceStatus.innerHTML = `<strong style="color: green;">📤 สถานะ: ส่งประกันแล้ว</strong>`;
                                            sendButton.remove(); // ลบปุ่มหลังส่งสำเร็จ
                                        } else {
                                            insuranceStatus.innerHTML = `<span style="color: red;">❌ ไม่สามารถอัปเดตสถานะได้</span>`;
                                        }
                                    })
                                    .catch(error => {
                                        console.error(error);
                                        insuranceStatus.innerHTML = `<span style="color: red;">❌ เกิดข้อผิดพลาดในการส่งประกัน</span>`;
                                    });
                                });
                        
                            } else if (infoData.data.insurance_submitted != 1)                                {
                                insuranceStatus.innerHTML = `<strong style="color: green;"></strong>`;
                                resultDiv.appendChild(insuranceStatus);
                            }
                        
                        } else {
                            statusMessage.innerHTML = `<span style="color: red;">❌ ไม่พบข้อมูลในระบบ</span>`;
                            addInfoForm.style.display = 'block';
                            resultDiv.appendChild(statusMessage);
                        }
                        

                        // ปุ่มเพิ่มข้อมูลเพิ่มเติม
                        const addInfoButton = document.createElement("button");
                        addInfoButton.textContent = "เพิ่มข้อมูลเพิ่มเติม";
                        addInfoButton.id = "addInfoButton";
                        resultDiv.appendChild(addInfoButton);

                        addInfoButton.addEventListener("click", function () {
                            addInfoForm.style.display = 'block';
                        });

                    })
                    .catch(error => {
                        resultDiv.innerHTML = "<p style='color:red;'>เกิดข้อผิดพลาดในการตรวจสอบข้อมูล</p>";
                        console.error(error);
                    });
                });

            } else {
                resultDiv.innerHTML = `<p style="color:red;">${data.message}</p>`;
            }
        })
        .catch(error => {
            resultDiv.innerHTML = "<p style='color:red;'>เกิดข้อผิดพลาดในการค้นหา</p>";
            console.error(error);
        });
    });
});

// เมนู popup
function toggleMenu() {
    const menuPopup = document.getElementById('menuPopup');
    menuPopup.style.left = (menuPopup.style.left === '0px') ? '-250px' : '0';
}

fetch('submit_insurance.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `room_number=${encodeURIComponent(updateRoomNumber)}`
})


