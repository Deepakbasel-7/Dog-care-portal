import pandas as pd
from sklearn.model_selection import train_test_split
from sklearn.tree import DecisionTreeClassifier
from sklearn.metrics import confusion_matrix, ConfusionMatrixDisplay, accuracy_score, precision_score, recall_score, f1_score
import matplotlib.pyplot as plt

data = pd.read_csv('training_data.csv')

# Encode categorical features using one-hot encoding
data_encoded = pd.get_dummies(data, columns=['gender', 'eating_habit', 'activity_level'])

# Separate features and target
X = data_encoded.drop('health_status', axis=1)

# If health_status is also a string (like "Healthy", "Sick"), encode it too
from sklearn.preprocessing import LabelEncoder
le = LabelEncoder()
y = le.fit_transform(data_encoded['health_status'])

# Split dataset
X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42)

# Train the model
model = DecisionTreeClassifier()
model.fit(X_train, y_train)

# Predict
y_pred = model.predict(X_test)

# Confusion Matrix
cm = confusion_matrix(y_test, y_pred)
disp = ConfusionMatrixDisplay(confusion_matrix=cm, display_labels=le.classes_)
disp.plot(cmap=plt.cm.Blues)
plt.title("Confusion Matrix")
plt.show()

# Print Metrics
print(f"Accuracy: {accuracy_score(y_test, y_pred) * 100:.2f}%")
print(f"Precision: {precision_score(y_test, y_pred, average='macro') * 100:.2f}%")
print(f"Recall: {recall_score(y_test, y_pred, average='macro') * 100:.2f}%")
print(f"F1 Score: {f1_score(y_test, y_pred, average='macro') * 100:.2f}%")
